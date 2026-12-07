<?php
session_start();

if (!isset($_SESSION["userid"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
</head>
<body>
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION["useruid"]); ?>!</h1>
    <p>Name: <?php echo htmlspecialchars($_SESSION["username"]); ?></p>
    <p>You are logged in with an active PHP session.</p>
    <a href="logout.php">Log Out</a>
</body>
</html>