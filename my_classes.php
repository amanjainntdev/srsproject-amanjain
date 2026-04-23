<?php
session_start();
include("config.php");

$db = new Database();
$conn = $db->connect();

if (!isset($_SESSION['user_id'])) {
    die("Please log in first.");
}

$currentUser = $_SESSION['user_id'];

$sql = "SELECT enrollments.enrollment_id, courses.course_code, courses.course_name, courses.semester
        FROM enrollments
        JOIN courses ON enrollments.course_id = courses.course_id
        WHERE enrollments.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $currentUser);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Classes</title>
</head>
<body>
    <h2>My Registered Classes</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>Course Code</th>
            <th>Course Name</th>
            <th>Semester</th>
            <th>Action</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['course_code']; ?></td>
            <td><?php echo $row['course_name']; ?></td>
            <td><?php echo $row['semester']; ?></td>
            <td><a href="delete_class.php?id=<?php echo $row['enrollment_id']; ?>">Delete</a></td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="enroll.php">Add More Courses</a>
</body>
</html>