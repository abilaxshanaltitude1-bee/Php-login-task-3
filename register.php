<?php
require_once "config.php";
require_once "functions.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit"])) {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $username = trim($_POST["uid"]);
    $pwd = $_POST["pwd"];
    $pwdRepeat = $_POST["pwdrepeat"];

    if (emptyInputSignup($name, $email, $username, $pwd, $pwdRepeat) !== false) {
        header("Location: register.php?error=emptyinput");
        exit();
    }
    if (invalidUid($username) !== false) {
        header("Location: register.php?error=invaliduid");
        exit();
    }
    if (invalidEmail($email) !== false) {
        header("Location: register.php?error=invalidemail");
        exit();
    }
    if (pwdMatch($pwd, $pwdRepeat) !== false) {
        header("Location: register.php?error=passwordsdontmatch");
        exit();
    }
    if (uidExists($conn, $username, $email) !== false) {
        header("Location: register.php?error=usernametaken");
        exit();
    }

    createUser($conn, $name, $email, $username, $pwd);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>
<body>
    <h2>Sign Up</h2>

    <?php
    if (isset($_GET["error"])) {
        $messages = [
            "emptyinput" => "Fill in all fields.",
            "invaliduid" => "Choose a proper username (letters and numbers only).",
            "invalidemail" => "Choose a proper email.",
            "passwordsdontmatch" => "Passwords don't match.",
            "stmtfailed" => "Something went wrong. Try again.",
            "usernametaken" => "Username or email already taken.",
            "none" => "You have signed up! You can now log in."
        ];
        if (isset($messages[$_GET["error"]])) {
            echo "<p>" . htmlspecialchars($messages[$_GET["error"]]) . "</p>";
        }
    }
    ?>

    <form action="register.php" method="post">
        <input type="text" name="name" placeholder="Full name...">
        <input type="text" name="email" placeholder="Email...">
        <input type="text" name="uid" placeholder="Username...">
        <input type="password" name="pwd" placeholder="Password...">
        <input type="password" name="pwdrepeat" placeholder="Repeat password...">
        <button type="submit" name="submit">Sign Up</button>
    </form>

    <p>Already have an account? <a href="login.php">Log in</a></p>
</body>
</html>