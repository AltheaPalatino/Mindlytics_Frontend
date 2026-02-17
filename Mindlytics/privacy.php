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
<title>Privacy Settings</title>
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

.option {
    background: #f5f5f5;
    padding: 15px;
    border-radius: 15px;
    margin-bottom: 15px;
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

<h2>Privacy Settings</h2>

<form>

<div class="option">
    <label>
        <input type="checkbox"> Make my profile private
    </label>
</div>

<div class="option">
    <label>
        <input type="checkbox" checked> Hide assessment results from others
    </label>
</div>

<div class="option">
    <label>
        <input type="checkbox"> Allow data for research (anonymous)
    </label>
</div>

<button type="submit">Save Settings</button>

</form>

</div>

</body>
</html>
