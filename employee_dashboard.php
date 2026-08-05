<?php
require_once __DIR__ . '/functions.php';
requireEmployeeLogin();

$employeeId = $_SESSION['employee_id'];
$employee = getEmployeeById($pdo, $employeeId);
if (!$employee) {
    session_destroy();
    header('Location: employee_login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background: #f4f7fb; }</style>
</head>
<body>
<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h4">Employee Dashboard</h2>
                    <p class="text-muted">Your account is active. Edit access is not available at this time.</p>
                </div>
                <a href="logout.php" class="btn btn-outline-secondary">Logout</a>
            </div>
            <div class="row gy-3">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center p-4">
                        <div class="mb-3">
                            <img src="<?php echo $employee['live_photo']; ?>" class="img-fluid rounded" alt="Live photo">
                        </div>
                        <h5><?php echo sanitize($employee['first_name'] . ' ' . $employee['last_name']); ?></h5>
                        <p class="text-muted mb-0">Employee ID: <?php echo sanitize($employee['employee_id'] ?: 'Not assigned'); ?></p>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm p-4">
                        <div class="row gy-3">
                            <div class="col-sm-6">
                                <strong>First Name</strong>
                                <div><?php echo sanitize($employee['first_name']); ?></div>
                            </div>
                            <div class="col-sm-6">
                                <strong>Last Name</strong>
                                <div><?php echo sanitize($employee['last_name']); ?></div>
                            </div>
                            <div class="col-sm-6">
                                <strong>Mobile Number</strong>
                                <div><?php echo sanitize($employee['mobile']); ?></div>
                            </div>
                            <div class="col-sm-6">
                                <strong>Email Address</strong>
                                <div><?php echo sanitize($employee['email']); ?></div>
                            </div>
                            <div class="col-sm-6">
                                <strong>Blood Group</strong>
                                <div><?php echo sanitize($employee['blood_group']); ?></div>
                            </div>
                            <div class="col-sm-6">
                                <strong>Age</strong>
                                <div><?php echo sanitize($employee['age']); ?></div>
                            </div>
                            <div class="col-sm-6">
                                <strong>Status</strong>
                                <div><?php echo sanitize($employee['status']); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
