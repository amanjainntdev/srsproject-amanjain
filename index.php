<?php
$pageTitle = 'Course Registration System';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-5 text-center">
                        <h1 class="display-5 fw-bold mb-3">Online Course Registration System</h1>
                        <p class="lead text-secondary mb-4">
                            This dynamic website allows students to register, log in, and manage course enrollment.
                        </p>
                        <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                            <a class="btn btn-primary btn-lg px-4" href="login.php">Login</a>
                            <a class="btn btn-outline-primary btn-lg px-4" href="register.php">Create Account</a>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-4 text-muted small">
                    Developed with PHP, MySQL, Bootstrap, and XAMPP.
                </div>
            </div>
        </div>
    </div>
</body>
</html>
