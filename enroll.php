<?php
session_start();
include("config.php");

$db = new Database();
$conn = $db->connect();

if (!isset($_SESSION['user_id'])) {
    die("Please log in first.");
}

$currentUser = $_SESSION['user_id'];

if (isset($_GET['course_id'])) {
    $course_id = intval($_GET['course_id']);

    $check = $conn->prepare("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?");
    $check->bind_param("si", $currentUser, $course_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)");
        $stmt->bind_param("si", $currentUser, $course_id);
        $stmt->execute();
    }
}

$courses = $conn->query("SELECT * FROM courses");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Enroll in Courses</title>
</head>
<body>
    <h2>Available Courses</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>Course Code</th>
            <th>Course Name</th>
            <th>Semester</th>
            <th>Action</th>
        </tr>
        <?php while($row = $courses->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['course_code']; ?></td>
            <td><?php echo $row['course_name']; ?></td>
            <td><?php echo $row['semester']; ?></td>
            <td><a href="enroll.php?course_id=<?php echo $row['course_id']; ?>">Add</a></td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="my_classes.php">View My Classes</a>
</body>
</html>