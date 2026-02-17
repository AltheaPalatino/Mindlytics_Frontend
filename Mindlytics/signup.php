<?php
require 'core/dbConfig.php';
session_start();

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username   = trim($_POST['username']);
    $birthday   = $_POST['birthday'];
    $age        = (int) $_POST['age'];
    $gender     = $_POST['gender'] ?? null;
    $year_level = $_POST['year_level'] ?? null;
    $email      = trim($_POST['email']);
    $password   = $_POST['password'];

    if (empty($username) || empty($birthday) || empty($age) || empty($email) || empty($password)) {
        $error = "Please fill in all required fields.";
    } else {

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare("INSERT INTO users 
                (username, birthday, age, gender, year_level, email, password_hash) 
                VALUES (?, ?, ?, ?, ?, ?, ?)");

            $stmt->execute([
                $username,
                $birthday,
                $age,
                $gender,
                $year_level,
                $email,
                $password_hash
            ]);

            $success = "Account created successfully!";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = "Username or Email already exists.";
            } else {
                $error = "Something went wrong.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mindlytics - Sign Up</title>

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
    width: 420px;
    background: #8ea6c9;
    padding: 35px;
    border-radius: 25px;
    max-height: 90vh;
    overflow-y: auto;
}

.form-container h2 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 28px;
}

input {
    width: 100%;
    padding: 12px;
    margin-bottom: 12px;
    border: none;
    border-radius: 25px;
    font-size: 14px;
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

.success {
    color: darkgreen;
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
            <img src="images/Minlytics_Logo_for_FrontPage.png" alt="Mindlytics Logo" class="logo-img">
        </div>
        <h1 style="letter-spacing: 15px;">Mindlytics</h1>
    </div>
</div>

<div class="right-panel">
    <div class="form-container">
        <h2>Sign Up</h2>

        <?php if($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="date" name="birthday" required>
            <input type="number" name="age" placeholder="Age" required>
            <input type="text" name="gender" placeholder="Gender">
            <input type="text" name="year_level" placeholder="Year Level">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Sign Up</button>
        </form>

        <div class="link">
            Already have an account? <a href="login.php">Login</a>
        </div>

    </div>
</div>

</body>
</html>
