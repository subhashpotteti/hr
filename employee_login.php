<?php
require_once __DIR__ . '/functions.php';

$message = flash('message');
$error = flash('error');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id = sanitize($_POST['employee_id'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$employee_id || !$password) {
        flash('error', 'Please enter both Employee ID and password.');
        header('Location: employee_login.php');
        exit;
    }

    $stmt = $pdo->prepare('SELECT * FROM employees WHERE employee_id = ?');
    $stmt->execute([$employee_id]);
    $employee = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$employee) {
        flash('error', 'Invalid credentials.');
        header('Location: employee_login.php');
        exit;
    }

    if (!password_verify($password, $employee['password'])) {
        flash('error', 'Invalid credentials.');
        header('Location: employee_login.php');
        exit;
    }

    if ($employee['status'] !== 'Active') {
        flash('error', 'Your account has not been approved by the administrator.');
        header('Location: employee_login.php');
        exit;
    }

    $_SESSION['employee_logged_in'] = true;
    $_SESSION['employee_id'] = $employee['id'];
    header('Location: employee_dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background: #f4f7fb; }</style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h4 mb-3">Employee Login</h2>
                    <?php if ($message): ?>
                        <div class="alert alert-success"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Employee ID</label>
                            <input type="text" class="form-control" name="employee_id" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="index.php">Back to Home</a>
                            <button type="submit" class="btn btn-primary">Log In</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
