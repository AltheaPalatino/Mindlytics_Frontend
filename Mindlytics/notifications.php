<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Notification Preferences</title>
<style>

body {
    background: #dedbd2;
    font-family: 'Segoe UI', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.card {
    background: white;
    padding: 40px;
    width: 450px;
    border-radius: 25px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    color: #5576a8;
    margin-bottom: 30px;
}

/* Toggle Switch */
.switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 24px;
}

.switch input { display: none; }

.slider {
    position: absolute;
    cursor: pointer;
    background-color: #ccc;
    border-radius: 24px;
    top: 0; left: 0; right: 0; bottom: 0;
    transition: .4s;
}

.slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background: white;
    border-radius: 50%;
    transition: .4s;
}

input:checked + .slider {
    background-color: #5576a8;
}

input:checked + .slider:before {
    transform: translateX(26px);
}

.option {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    background: #f5f5f5;
    padding: 15px;
    border-radius: 15px;
}

button {
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    border: none;
    background: #5576a8;
    color: white;
    font-weight: bold;
    cursor: pointer;
    margin-top: 15px;
}

button:hover {
    background: #445f8a;
}

.back-btn {
    display: inline-block;
    background: #8ea6c9;
    color: white;
    padding: 8px 15px;
    border-radius: 12px;
    text-decoration: none;
    font-size: 13px;
    margin-bottom: 20px;
    transition: 0.3s;
}

.back-btn:hover {
    background: #5576a8;
}

</style>
</head>
<body>

<div class="card">

<a href="home.php" class="back-btn">← Back</a>

<h2>Notification Preferences</h2>

<form>

<div class="option">
    <span>Email Notifications</span>
    <label class="switch">
        <input type="checkbox" checked>
        <span class="slider"></span>
    </label>
</div>

<div class="option">
    <span>Weekly Stress Summary</span>
    <label class="switch">
        <input type="checkbox">
        <span class="slider"></span>
    </label>
</div>

<div class="option">
    <span>Assessment Reminders</span>
    <label class="switch">
        <input type="checkbox">
        <span class="slider"></span>
    </label>
</div>

<button type="submit">Save Preferences</button>

</form>

</div>

</body>
</html>
