<?php
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Employee System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background: #f4f7fb; } .sidebar { min-height: 100vh; background: #0d6efd; color: #fff; } .sidebar a { color: #fff; text-decoration: none; } .sidebar a.active, .sidebar a:hover { background: rgba(255,255,255,.1); }</style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 sidebar py-4 px-4">
            <h4 class="mb-4">Admin Panel</h4>
            <nav class="nav flex-column">
                <a class="nav-link active" href="index.php">Dashboard</a>
                <a class="nav-link" href="employee_list.php">Employees</a>
                <a class="nav-link" href="admin_requests.php">Employee Requests</a>
            </nav>
        </div>
        <div class="col-md-9 py-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h4">Admin Dashboard</h2>
                    <p class="text-muted">Use the sidebar to manage employees and employee requests.</p>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4">
                                <h5>Registration</h5>
                                <p class="mb-3">Register a new employee from the public form.</p>
                                <a href="register.php" class="btn btn-primary">Open Registration</a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4">
                                <h5>Employee Login</h5>
                                <p class="mb-3">Employee can log in once approved.</p>
                                <a href="employee_login.php" class="btn btn-primary">Open Login</a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm p-4">
                                <h5>Requests</h5>
                                <p class="mb-3">Review and approve new employees.</p>
                                <a href="admin_requests.php" class="btn btn-primary">View Requests</a>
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
