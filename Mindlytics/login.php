<?php
require 'core/dbConfig.php';
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header("Location: home.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mindlytics - Login</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    height: 100vh;
    display: flex;
}

/* LEFT SIDE */
.left-panel {
    width: 40%;
    background: #5b79a6;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
}

.logo-box {
    text-align: center;
    color: white;
}

.logo-img {
    width: 250px;
    height: auto;
    display: block;
    margin: 0 auto 15px auto;
    background: none;
    border: none;
}

/* RIGHT SIDE */
.right-panel {
    width: 60%;
    background: #dedbd2;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* FORM BOX */
.form-container {
    width: 400px;
    background: #8ea6c9;
    padding: 40px;
    border-radius: 25px;
}

.form-container h2 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 28px;
}

input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: none;
    border-radius: 25px;
    font-size: 15px;
}

button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 25px;
    background: #2e4057;
    color: white;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    opacity: 0.9;
}

.error {
    color: darkred;
    margin-bottom: 10px;
    text-align: center;
}

.link {
    text-align: center;
    margin-top: 15px;
}

.link a {
    text-decoration: none;
    color: #2e4057;
    font-weight: bold;
}

</style>
</head>

<body>

<div class="left-panel">
    <div class="logo-box">
        <div class="logo-placeholder">
            <img src="images/Mindlytics_logo_for_WholePage.png"alt="Mindlytics Logo" class="logo-img">
        </div>
        <h1 style="letter-spacing: 15px;">Mindlytics</h1>
    </div>
</div>

<div class="right-panel">
    <div class="form-container">
        <h2>Login</h2>

        <?php if($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <div class="link">
            Don't have an account? <a href="signup.php">Sign Up</a>
        </div>
    </div>
</div>

</body>
</html>

