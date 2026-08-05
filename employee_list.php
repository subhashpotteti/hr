<?php
require_once __DIR__ . '/functions.php';
$employees = $pdo->query('SELECT * FROM employees ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Employees</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background: #f4f7fb; } .sidebar { min-height: 100vh; background: #0d6efd; color: #fff; } .sidebar a { color: #fff; text-decoration: none; } .sidebar a.active, .sidebar a:hover { background: rgba(255,255,255,.1); }</style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 sidebar py-4 px-4">
            <h4 class="mb-4">Admin Panel</h4>
            <nav class="nav flex-column">
                <a class="nav-link" href="index.php">Dashboard</a>
                <a class="nav-link active" href="employee_list.php">Employees</a>
                <a class="nav-link" href="admin_requests.php">Employee Requests</a>
            </nav>
        </div>
        <div class="col-md-9 py-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h4 mb-3">Employees</h2>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Employee ID</th>
                                    <th>Name</th>
                                    <th>Mobile</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Registered</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($employees as $employee): ?>
                                    <tr>
                                        <td><?php echo sanitize($employee['employee_id'] ?: 'Not assigned'); ?></td>
                                        <td><?php echo sanitize($employee['first_name'] . ' ' . $employee['last_name']); ?></td>
                                        <td><?php echo sanitize($employee['mobile']); ?></td>
                                        <td><?php echo sanitize($employee['email']); ?></td>
                                        <td><?php echo sanitize($employee['status']); ?></td>
                                        <td><?php echo sanitize($employee['created_at']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
