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
<title>Mindlytics - Home</title>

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


/* NAVBAR */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 60px;
}

/* Logo */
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

/* Menu */
.menu {
    background: white;
    border: 3px solid black;
    border-radius: 40px;
    padding: 8px 30px;
    display: flex;
    gap: 40px;
}

.menu a {
    text-decoration: none;
    font-weight: bold;
    color: black;
}

.menu a.active {
    color: #5b79a6;
    border-bottom: 3px solid #5b79a6;
    padding-bottom: 3px;
}

/* Right icons */
.icons {
    display: flex;
    gap: 20px;
    font-size: 22px;
}

/* HERO SECTION */
.hero {
    padding: 40px 100px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 30px;
    width: 1400px;

}

.hero-text {
    max-width: 600px;
}

.hero-text h1 {
    font-size: 48px;
    margin-bottom: 20px;
}

.hero-text p {
    font-size: 18px;
    line-height: 1.6;
}

.arrow-container {
    cursor: pointer;
    transition: transform 0.2s ease;
}

.arrow-container:hover {
    transform: scale(1.05);
}

.arrow-img {
    width: 300px;
}


/* Bottom Banner */
.banner {
    margin: 40px 100px;
    background: #aab4c4;
    border-radius: 40px;
    padding: 30px;
    display: flex;
    justify-content: center;
}

.banner img {
    width: 300%;
    max-width: 500px;
    border-radius: 20px;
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

<!-- NAVBAR -->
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

<!-- HERO -->
<div class="hero">

    <div class="hero-text">
        <h1>Track Your Lifestyle,<br>Clear Your Mind.</h1>
        <p>
            With Mindlytics, daily lifestyle habits are monitored
            to support mental wellness and improve focus and clarity.
        </p>
    </div>

    <a href="assessment.php" class="arrow-container">
    <img src="images/Clickables.png" class="arrow-img" alt="Go to Assessment">
</a>


</div>

<!-- BANNER IMAGE -->
<div class="banner">
    <img src="images/Homepage_Img.png" alt="Banner Image">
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


