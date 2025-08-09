
<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'user') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Home</title>
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    <p>This is the user dashboard.</p>
    <a href="logout.php">Logout</a>
</body>
</html>