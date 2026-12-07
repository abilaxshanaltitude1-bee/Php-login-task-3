<?php
session_start();
if (isset($_SESSION["userid"])) {
    header("Location: welcome.php");
    exit();
}

require_once "config.php";
require_once "functions.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit"])) {
    $username = trim($_POST["uid"]);
    $pwd = $_POST["pwd"];

    if (emptyInputLogin($username, $pwd) !== false) {
        header("Location: login.php?error=emptyinput");
        exit();
    }

    loginUser($conn, $username, $pwd);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h2>Log In</h2>

    <?php
    if (isset($_GET["error"])) {
        if ($_GET["error"] === "emptyinput") {
            echo "<p>Fill in all fields.</p>";
        } elseif ($_GET["error"] === "wronglogin") {
            echo "<p>Incorrect login information.</p>";
        }
    }
    ?>

    <form action="login.php" method="post">
        <input type="text" name="uid" placeholder="Username or Email...">
        <input type="password" name="pwd" placeholder="Password...">
        <button type="submit" name="submit">Log In</button>
    </form>

    <p>Need an account? <a href="register.php">Sign up</a></p>
</body>
</html>