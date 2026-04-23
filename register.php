<?php
require_once 'config.php';

$db = new Database();
$conn = $db->connect();
$message = '';
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = sanitize_input($_POST['user_id'] ?? '');
    $fullName = sanitize_input($_POST['full_name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $program = sanitize_input($_POST['program'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($userId === '' || $fullName === '' || $email === '' || $phone === '' || $program === '' || $password === '') {
        $message = 'Please complete all required fields.';
        $messageType = 'danger';
    } else {
        $checkStatement = $conn->prepare('SELECT id FROM users WHERE user_id = ?');
        $checkStatement->bind_param('s', $userId);
        $checkStatement->execute();
        $checkStatement->store_result();

        if ($checkStatement->num_rows > 0) {
            $message = 'That user ID already exists. Please choose a different user ID.';
            $messageType = 'danger';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $insertStatement = $conn->prepare(
                'INSERT INTO users (user_id, full_name, email, phone, program, password_hash) VALUES (?, ?, ?, ?, ?, ?)'
            );
            $insertStatement->bind_param('ssssss', $userId, $fullName, $email, $phone, $program, $hashedPassword);

            if ($insertStatement->execute()) {
                $message = 'Registration successful. You can now sign in.';
                $messageType = 'success';
            } else {
                $message = 'Registration failed. Please try again.';
                $messageType = 'danger';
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
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h2 class="fw-bold mb-1">Create Your Account</h2>
                                <p class="text-secondary mb-0">Register as a new user for the course registration system.</p>
                            </div>
                            <a href="index.php" class="btn btn-sm btn-outline-secondary">Home</a>
                        </div>

                        <?php if ($message !== ''): ?>
                            <div class="alert alert-<?php echo $messageType; ?>" role="alert">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="register.php" class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">User ID</label>
                                <input type="text" class="form-control" name="user_id" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="full_name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Program</label>
                                <input type="text" class="form-control" name="program" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <div class="col-12 d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Register</button>
                            </div>
                            <div class="col-12 text-center small">
                                Already registered? <a href="login.php">Login here</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
