<?php
session_start();
include("config.php");

$db = new Database();
$conn = $db->connect();

if (!isset($_SESSION['user_id'])) {
    die("Please log in first.");
}

if (isset($_GET['id'])) {
    $enrollment_id = intval($_GET['id']);
    $currentUser = $_SESSION['user_id'];

    $stmt = $conn->prepare("DELETE FROM enrollments WHERE enrollment_id = ? AND user_id = ?");
    $stmt->bind_param("is", $enrollment_id, $currentUser);
    $stmt->execute();
}

header("Location: my_classes.php");
exit();
?>