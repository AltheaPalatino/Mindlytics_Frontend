<?php
session_start();
require "core/dbConfig.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT username, email, birthday, gender, year_level FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>
<style>

body {
    background: #dedbd2;
    font-family: 'Segoe UI', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.profile-card {
    background: white;
    padding: 40px;
    width: 500px;
    border-radius: 25px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    color: #5576a8;
    margin-bottom: 30px;
}

.info {
    background: #f5f5f5;
    padding: 15px;
    border-radius: 15px;
    margin-bottom: 12px;
}

strong {
    color: #5576a8;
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

<div class="profile-card">

<a href="home.php" class="back-btn">← Back</a>

<h2>My Profile</h2>

<div class="info"><strong>Username:</strong> <?= $user['username'] ?></div>
<div class="info"><strong>Email:</strong> <?= $user['email'] ?></div>
<div class="info"><strong>Birthday:</strong> <?= $user['birthday'] ?></div>
<div class="info"><strong>Gender:</strong> <?= $user['gender'] ?></div>
<div class="info"><strong>Year Level:</strong> <?= $user['year_level'] ?></div>

</div>

</body>
</html>
