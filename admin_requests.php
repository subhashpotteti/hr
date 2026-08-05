<?php
require_once __DIR__ . '/functions.php';

$error = flash('error');
$message = flash('message');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve'])) {
    $employeeId = (int)($_POST['employee_record_id'] ?? 0);
    $assignedId = sanitize($_POST['assigned_employee_id'] ?? '');

    if (!$employeeId || !$assignedId) {
        flash('error', 'Employee ID is required to approve.');
        header('Location: admin_requests.php');
        exit;
    }

    $stmt = $pdo->prepare('SELECT id FROM employees WHERE employee_id = ?');
    $stmt->execute([$assignedId]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($existing) {
        flash('error', 'The Employee ID is already assigned.');
        header('Location: admin_requests.php');
        exit;
    }

    $stmt = $pdo->prepare('UPDATE employees SET employee_id = ?, status = ?, approved_by = ?, approved_at = NOW(), updated_at = NOW() WHERE id = ?');
    $stmt->execute([$assignedId, 'Active', 'admin', $employeeId]);
    flash('message', 'Employee activated successfully.');
    header('Location: admin_requests.php');
    exit;
}

$employees = $pdo->query('SELECT * FROM employees ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Employee Requests</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background: #f4f7fb; } .sidebar { min-height: 100vh; background: #0d6efd; color: #fff; }
        .sidebar a { color: #fff; text-decoration: none; }
        .sidebar a.active, .sidebar a:hover { background: rgba(255,255,255,.1); }
        .profile-photo { width: 60px; height: 60px; object-fit: cover; border-radius: 0.5rem; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 sidebar py-4 px-4">
            <h4 class="mb-4">Admin Panel</h4>
            <nav class="nav flex-column">
                <a class="nav-link active py-2" href="index.php">Dashboard</a>
                <a class="nav-link py-2" href="employee_list.php">Employees</a>
                <a class="nav-link py-2" href="admin_requests.php">Employee Requests</a>
            </nav>
        </div>
        <div class="col-md-9 py-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2 class="h4">Employee Requests</h2>
                            <p class="text-muted">Review newly registered employees and approve them with an Employee ID.</p>
                        </div>
                    </div>
                    <?php if ($message): ?>
                        <div class="alert alert-success"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Photo</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Mobile</th>
                                    <th>Email</th>
                                    <th>Age</th>
                                    <th>Aadhaar</th>
                                    <th>PAN</th>
                                    <th>Blood Group</th>
                                    <th>Emergency Contact</th>
                                    <th>Address</th>
                                    <th>Registered</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($employees as $employee): ?>
                                    <tr>
                                        <td><img src="<?php echo sanitize($employee['live_photo']); ?>" alt="Photo" class="profile-photo"></td>
                                        <td><?php echo sanitize($employee['first_name']); ?></td>
                                        <td><?php echo sanitize($employee['last_name']); ?></td>
                                        <td><?php echo sanitize($employee['mobile']); ?></td>
                                        <td><?php echo sanitize($employee['email']); ?></td>
                                        <td><?php echo sanitize($employee['age']); ?></td>
                                        <td><?php echo sanitize($employee['aadhaar_number']); ?></td>
                                        <td><?php echo sanitize($employee['pan_number']); ?></td>
                                        <td><?php echo sanitize($employee['blood_group']); ?></td>
                                        <td><?php echo sanitize($employee['emergency_contact_name'] . ' (' . $employee['emergency_contact_number'] . ')'); ?></td>
                                        <td><?php echo sanitize(formatAddress($employee)); ?></td>
                                        <td><?php echo sanitize($employee['created_at']); ?></td>
                                        <td><?php echo sanitize($employee['status']); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $employee['id']; ?>">View</button>
                                            <?php if ($employee['status'] === 'Inactive'): ?>
                                                <button class="btn btn-sm btn-success mt-2" data-bs-toggle="modal" data-bs-target="#approveModal<?php echo $employee['id']; ?>">Activate</button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="viewModal<?php echo $employee['id']; ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Employee Details</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row gy-3">
                                                        <div class="col-md-4 text-center">
                                                            <img src="<?php echo sanitize($employee['live_photo']); ?>" class="img-fluid rounded mb-3" alt="Live photo">
                                                            <p><strong>Status:</strong> <?php echo sanitize($employee['status']); ?></p>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <dl class="row">
                                                                <dt class="col-sm-4">Name</dt>
                                                                <dd class="col-sm-8"><?php echo sanitize($employee['first_name'] . ' ' . $employee['last_name']); ?></dd>
                                                                <dt class="col-sm-4">Mobile</dt>
                                                                <dd class="col-sm-8"><?php echo sanitize($employee['mobile']); ?></dd>
                                                                <dt class="col-sm-4">Email</dt>
                                                                <dd class="col-sm-8"><?php echo sanitize($employee['email']); ?></dd>
                                                                <dt class="col-sm-4">Age</dt>
                                                                <dd class="col-sm-8"><?php echo sanitize($employee['age']); ?></dd>
                                                                <dt class="col-sm-4">Gender</dt>
                                                                <dd class="col-sm-8"><?php echo sanitize($employee['gender']); ?></dd>
                                                                <dt class="col-sm-4">Blood Group</dt>
                                                                <dd class="col-sm-8"><?php echo sanitize($employee['blood_group']); ?></dd>
                                                                <dt class="col-sm-4">Aadhaar</dt>
                                                                <dd class="col-sm-8"><?php echo sanitize($employee['aadhaar_number']); ?></dd>
                                                                <dt class="col-sm-4">PAN</dt>
                                                                <dd class="col-sm-8"><?php echo sanitize($employee['pan_number']); ?></dd>
                                                                <dt class="col-sm-4">Emergency Contact</dt>
                                                                <dd class="col-sm-8"><?php echo sanitize($employee['emergency_contact_name'] . ' (' . $employee['emergency_contact_relation'] . ')'); ?></dd>
                                                                <dt class="col-sm-4">Emergency Number</dt>
                                                                <dd class="col-sm-8"><?php echo sanitize($employee['emergency_contact_number']); ?></dd>
                                                                <dt class="col-sm-4">Address</dt>
                                                                <dd class="col-sm-8"><?php echo sanitize(formatAddress($employee)); ?></dd>
                                                                <dt class="col-sm-4">Registered</dt>
                                                                <dd class="col-sm-8"><?php echo sanitize($employee['created_at']); ?></dd>
                                                            </dl>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <?php if ($employee['status'] === 'Inactive'): ?>
                                        <div class="modal fade" id="approveModal<?php echo $employee['id']; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Activate Employee</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form method="POST">
                                                        <div class="modal-body">
                                                            <input type="hidden" name="employee_record_id" value="<?php echo $employee['id']; ?>">
                                                            <div class="mb-3">
                                                                <label class="form-label">Name</label>
                                                                <input type="text" class="form-control" value="<?php echo sanitize($employee['first_name'] . ' ' . $employee['last_name']); ?>" disabled>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Mobile</label>
                                                                <input type="text" class="form-control" value="<?php echo sanitize($employee['mobile']); ?>" disabled>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Email</label>
                                                                <input type="text" class="form-control" value="<?php echo sanitize($employee['email']); ?>" disabled>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Assign Employee ID</label>
                                                                <input type="text" class="form-control" name="assigned_employee_id" placeholder="EMP0001" required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" name="approve" class="btn btn-primary">Save</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
