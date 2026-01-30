<?php
session_start();
include 'backend/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="styles.css" rel="stylesheet">
</head>
<body>
    <h1>Login</h1>

    <?php 
    if (isset($_GET['status']) && $_GET['status'] === 'loggedout') {
        echo "<script> 
                alert('You have been logged out successfully.');
            </script>";
        }
    ?>

    <?php 
    if (isset($_GET['newuser'])) {
        $name = htmlspecialchars($_GET['newuser']);
        echo "<script> 
            alert('Welcome, $name! Please login with your generated password.');
        </script>";
    }
    ?>

    <form id="admin-form" class="admin-form" action="backend/login-handler.php" method="POST">
        <input type="hidden" name="step" id="step" value="login">

        <div class = "fields">
            <label id="input-label">Email: </label>
            <input type="text" id="email" name="email"> 
        </div>

        <div class = "fields">
            <label id="password-label">Password: </label>
            <input type="password" id="password" name="password">
        </div>

        <button type="submit" class="loginButton" id="loginButton">Login</button>

    </form>

        <p class="signUpText">
        <p>Don't have an account?
            <a href="sign-up.php" id="signUp">Sign up here.</a>
        </p>    
    
</body>
</html>
