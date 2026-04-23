<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    die("Please log in first.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Enrollment Dashboard</title>
</head>
<body>
    <h1>Enrollment Dashboard</h1>
    <p>Welcome, <?php echo $_SESSION['user_id']; ?>.</p>

    <p><a href="enroll.php">Register for Classes</a></p>
    <p><a href="my_classes.php">View My Registered Classes</a></p>
    <p><a href="logout.php">Logout</a></p>
</body>
</html>