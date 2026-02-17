<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mindlytics - Summary</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}


html, body {
    height: 100%;
}

body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* ================= NAVBAR ================= */

.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 60px;
}

.logo {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo img {
    width: 40px;
}

.logo span {
    font-size: 20px;
    font-weight: bold;
}

/* OVAL MENU (LIKE IMAGE) */
.menu {
    background: #e9e5db;
    border: 3px solid black;
    border-radius: 40px;
    padding: 8px 40px;
    display: flex;
    gap: 50px;
}

.menu a {
    text-decoration: none;
    font-weight: bold;
    color: black;
    font-size: 16px;
}

.menu a.active {
    color: #5b79a6;
}

/* ================= ICONS ================= */

.icons {
    display: flex;
    gap: 20px;
    font-size: 22px;
}

.icon-wrapper {
    position: relative;
    cursor: pointer;
}

.icon-wrapper span {
    font-size: 22px;
}

/* Dropdown */

.dropdown {
    display: none;
    position: absolute;
    right: 0;
    top: 35px;
    background: white;
    padding: 15px;
    border-radius: 15px;
    width: 200px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    z-index: 100;
}

.dropdown h4 {
    margin-bottom: 10px;
    border-bottom: 1px solid #ddd;
    padding-bottom: 5px;
}

.dropdown a {
    display: block;
    text-decoration: none;
    color: black;
    margin: 8px 0;
    font-size: 14px;
}

.dropdown a:hover {
    color: #5b79a6;
}

.dropdown p {
    font-size: 14px;
    margin-bottom: 10px;
}

/* ================= SUMMARY CONTENT ================= */

.summary-container {
    padding: 30px 100px;
}

/* BIG TOP BOX */
.top-summary {
    background: #8ea6c9;
    height: 220px;
    border-radius: 25px;
    margin-bottom: 50px;
}

/* SMALL CARDS ROW */
.card-row {
    display: flex;
    justify-content: space-between;
}

.summary-card {
    width: 18%;
    height: 170px;
    background: #5576a8;
    border-radius: 25px;
}


.page-content {
    flex: 1; /* pushes footer down */
}

/* Flexible Footer */
.footer {
    background: #5576a8;
    color: white;
    text-align: center;
    padding: 15px 0;
    font-weight: bold;
    letter-spacing: 2px;
}


</style>
</head>

<body>

<div class="page-content">

<!-- ================= NAVBAR ================= -->

<div class="navbar">

    <div class="logo">
        <img src="images/Mindlytics_logo_for_WholePage.png" alt="logo">
        <span>Mindlytics</span>
    </div>

    <div class="menu">
        <a href="home.php" class="<?= ($currentPage == 'home.php') ? 'active' : '' ?>">Home</a>
        <a href="assessment.php" class="<?= ($currentPage == 'assessment.php') ? 'active' : '' ?>">Assessment</a>
        <a href="summary.php" class="<?= ($currentPage == 'summary.php') ? 'active' : '' ?>">Summary</a>
    </div>

    <!-- SETTINGS + ACCOUNT ICONS -->
<div class="icons">

    <div class="icon-wrapper">
        <span id="settingsBtn">⚙️</span>
        <div class="dropdown" id="settingsMenu">
            <h4>Settings</h4>
            <a href="change_password.php">Change Password</a>
            <a href="notifications.php">Notification Preferences</a>
            <a href="privacy.php">Privacy Settings</a>
        </div>
    </div>

    <div class="icon-wrapper">
        <span id="accountBtn">👤</span>
        <div class="dropdown" id="accountMenu">
            <h4>My Account</h4>
            <p><strong>User:</strong> <?= $_SESSION['username']; ?></p>
            <a href="profile.php">View Profile</a>
            <a href="logout.php" style="color:red;">Logout</a>
        </div>
    </div>

</div>

</div>

<!-- ================= SUMMARY CONTENT ================= -->

<div class="summary-container">

    <div class="top-summary">
        <!-- You can put chart / summary text here -->
    </div>

    <div class="card-row">
        <div class="summary-card"></div>
        <div class="summary-card"></div>
        <div class="summary-card"></div>
        <div class="summary-card"></div>
        <div class="summary-card"></div>
    </div>

</div>

</div>

<script>

const settingsBtn = document.getElementById("settingsBtn");
const accountBtn = document.getElementById("accountBtn");

const settingsMenu = document.getElementById("settingsMenu");
const accountMenu = document.getElementById("accountMenu");

settingsBtn.addEventListener("click", () => {
    settingsMenu.style.display =
        settingsMenu.style.display === "block" ? "none" : "block";
    accountMenu.style.display = "none";
});

accountBtn.addEventListener("click", () => {
    accountMenu.style.display =
        accountMenu.style.display === "block" ? "none" : "block";
    settingsMenu.style.display = "none";
});

window.addEventListener("click", function(e) {
    if (!e.target.closest(".icon-wrapper")) {
        settingsMenu.style.display = "none";
        accountMenu.style.display = "none";
    }
});

</script>

<footer class="footer">
    <p>@MINDLYTICS</p>
</footer>

</body>
</html>
