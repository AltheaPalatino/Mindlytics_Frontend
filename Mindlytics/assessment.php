<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$currentPage = basename($_SERVER['PHP_SELF']);

/* ============================= */
/* HANDLE FORM SUBMISSION */
/* ============================= */

$showResult = false;
$score = 0;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $q1 = isset($_POST['q1']) ? (int)$_POST['q1'] : 0;
    $q2 = isset($_POST['q2']) ? (int)$_POST['q2'] : 0;
    $q3 = isset($_POST['q3']) ? (int)$_POST['q3'] : 0;

    $score = $q1 + $q2 + $q3;

    $_SESSION['final_score'] = $score;
    $_SESSION['assessment_done'] = true;

    $showResult = true;
}

/* If already finished */
if (isset($_SESSION['assessment_done']) && $_SESSION['assessment_done'] === true) {
    $showResult = true;
    $score = $_SESSION['final_score'];
}

/* LEVEL LOGIC */
if ($showResult) {

    // ===== 4 LEVEL LOGIC =====
    if ($score <= 5) {
        $level = "Low";
        $position = "10%";
        $color = "#a8d5a2";
    } elseif ($score <= 10) {
        $level = "Mild";
        $position = "35%";
        $color = "#f6d55c";
    } elseif ($score <= 15) {
        $level = "Moderate";
        $position = "65%";
        $color = "#f4a261";
    } else {
        $level = "High";
        $position = "90%";
        $color = "#e63946";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mindlytics - Assessment</title>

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

.icons {
    display: flex;
    gap: 20px;
    font-size: 22px;
    align-items: center;
}

.icon-wrapper {
    position: relative;
    cursor: pointer;
}

.icon-wrapper span {
    font-size: 22px;
}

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

.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 60px;
}

.logo { display: flex; align-items: center; gap: 10px; }
.logo img { width: 40px; }
.logo span { font-size: 20px; font-weight: bold; }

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
}

.icons { display: flex; gap: 20px; font-size: 22px; }

.assessment-container { padding: 40px 120px; }

.category-box {
    background: #8ea6c9;
    border-radius: 20px;
    overflow: hidden;
}

.category-header {
    background: #5b79a6;
    color: white;
    text-align: center;
    padding: 15px;
    font-size: 24px;
    font-weight: bold;
}

.category-content { padding: 30px; }

.question { margin-bottom: 25px; }

.question h3 { margin-bottom: 10px; }

.question label {
    display: block;
    margin: 5px 0;
}

.button-group {
    margin-top: 30px;
    display: flex;
    justify-content: space-between;
}

.btn {
    background: #5b79a6;
    border: none;
    padding: 12px 60px;
    border-radius: 10px;
    font-size: 18px;
    cursor: pointer;
    text-decoration: none;
    color: black;
    font-weight: bold;
}

.btn:hover { opacity: 0.9; }

/* RESULT STYLES */
.result-wrapper {
    display: flex;
    gap: 80px;
    align-items: center;
}

.result-image {
    width: 350px;
    height: 300px;
    background: #8ea6c9;
    border-radius: 20px;
}

.bar-container {
    position: relative;
    margin: 40px 0;
}

.bar {
    height: 30px;
    border-radius: 20px;
    border: 4px solid black;
    display: flex;
    overflow: hidden;
}

.segment { flex: 1; }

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
        <img src="images/Mindlytics_logo_for_WholePage.png">
        <span>Mindlytics</span>
    </div>

    <div class="menu">
        <a href="home.php">Home</a>
        <a href="assessment.php" class="active">Assessment</a>
        <a href="summary.php">Summary</a>
    </div>

<div class="icons">

    <!-- SETTINGS -->
    <div class="icon-wrapper">
        <span id="settingsBtn">⚙️</span>
        <div class="dropdown" id="settingsMenu">
            <h4>Settings</h4>
            <a href="change_password.php">Change Password</a>
            <a href="notifications.php">Notification Preferences</a>
            <a href="privacy.php">Privacy Settings</a>
        </div>
    </div>

    <!-- ACCOUNT -->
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

<!-- MAIN CONTENT -->
<div class="assessment-container">

<?php if (!$showResult): ?>

<form method="POST">

<div class="category-box">
    <div class="category-header">Assessment Questions</div>
    <div class="category-content">

        <div class="question">
            <h3>1. How often do you feel stressed?</h3>
            <label><input type="radio" name="q1" value="1" required> Rarely</label>
            <label><input type="radio" name="q1" value="2"> Sometimes</label>
            <label><input type="radio" name="q1" value="3"> Often</label>
        </div>

        <div class="question">
            <h3>2. How well do you sleep?</h3>
            <label><input type="radio" name="q2" value="1" required> Good</label>
            <label><input type="radio" name="q2" value="2"> Average</label>
            <label><input type="radio" name="q2" value="3"> Poor</label>
        </div>

        <div class="question">
            <h3>3. How focused are you daily?</h3>
            <label><input type="radio" name="q3" value="1" required> Very Focused</label>
            <label><input type="radio" name="q3" value="2"> Sometimes Distracted</label>
            <label><input type="radio" name="q3" value="3"> Easily Distracted</label>
        </div>

    </div>
</div>

<div class="button-group">
    <a href="home.php" class="btn">Back</a>
    <button type="submit" class="btn">Submit</button>
</div>

</form>

<?php else: ?>

<div class="result-wrapper">

    <div class="result-image"></div>

    <div style="flex:1;">
        <h1>Your Result</h1>

        <div class="bar-container">
            <div style="
                position:absolute;
                top:-30px;
                left: <?= $position ?>;
                transform:translateX(-50%);
                background: <?= $color ?>;
                padding:5px 15px;
                border-radius:10px;
                font-weight:bold;
                color:white;">
                <?= $level ?> (<?= $score ?>)
            </div>

            <div class="bar">
                <div class="segment" style="background:#a8c3e6;"></div>
                <div class="segment" style="background:#5b79a6;"></div>
                <div class="segment" style="background:#2f4a75;"></div>
                <div class="segment" style="background:#0C2C55;"></div>

            </div>
        </div>

        <div style="margin-top:20px;">
            <p>Your mental wellness level is <strong><?= $level ?></strong>.</p>
        </div>

        <div style="margin-top:20px;">
            <a href="assessment.php?reset=1" class="btn">Retake Assessment</a>
        </div>
    </div>

</div>

<?php endif; ?>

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
