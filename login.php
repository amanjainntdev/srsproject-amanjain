<?php
require_once 'config.php';
session_start();

$db = new Database();
$conn = $db->connect();
$message = '';
$messageType = 'danger';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = sanitize_input($_POST['user_id'] ?? '');
    $password = $_POST['password'] ?? '';

    $statement = $conn->prepare('SELECT id, full_name, password_hash FROM users WHERE user_id = ?');
    $statement->bind_param('s', $userId);
    $statement->execute();
    $result = $statement->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $userId;
        $_SESSION['full_name'] = $user['full_name'];
        header('Location: enrollment.php');
        exit;
    } else {
        $message = 'Invalid user ID or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h2 class="fw-bold mb-1">User Login</h2>
                                <p class="text-secondary mb-0">Sign in with your registered credentials.</p>
                            </div>
                            <a href="index.php" class="btn btn-sm btn-outline-secondary">Home</a>
                        </div>

                        <?php if ($message !== ''): ?>
                            <div class="alert alert-<?php echo $messageType; ?>" role="alert">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="login.php" class="row g-3">
                            <div class="col-12">
                                <label class="form-label">User ID</label>
                                <input type="text" class="form-control" name="user_id" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <div class="col-12 d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Login</button>
                            </div>
                            <div class="col-12 text-center small">
                                New user? <a href="register.php">Register here</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
