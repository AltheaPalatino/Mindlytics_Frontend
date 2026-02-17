<?php
session_start();
require "core/dbConfig.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $stmt = $conn->prepare("SELECT password_hash FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (password_verify($current, $user['password_hash'])) {

        if ($new === $confirm) {
            $newHash = password_hash($new, PASSWORD_DEFAULT);

            $update = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            $update->bind_param("si", $newHash, $_SESSION['user_id']);
            $update->execute();

            $message = "Password updated successfully!";
        } else {
            $message = "New passwords do not match.";
        }

    } else {
        $message = "Current password is incorrect.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Change Password</title>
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
    width: 420px;
    border-radius: 25px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #5576a8;
}

input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 12px;
    border: 1px solid #ccc;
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
    transition: 0.3s;
}

button:hover {
    background: #445f8a;
}

.message {
    text-align: center;
    margin-top: 15px;
    font-weight: bold;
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

<div class="card">

<a href="home.php" class="back-btn">← Back</a>

<h2>Change Password</h2>

<form method="POST">
<input type="password" name="current_password" placeholder="Current Password" required>
<input type="password" name="new_password" placeholder="New Password" required>
<input type="password" name="confirm_password" placeholder="Confirm Password" required>
<button type="submit">Update Password</button>
</form>

<div class="message"><?= $message ?></div>
</div>

</body>
</html>
