<?php
require_once __DIR__ . '/functions.php';
$message = flash('message');
$error = flash('error');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize($_POST['first_name'] ?? '');
    $last_name = sanitize($_POST['last_name'] ?? '');
    $mobile = sanitize($_POST['mobile'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $age = sanitize($_POST['age'] ?? '');
    $gender = sanitize($_POST['gender'] ?? '');
    $blood_group = sanitize($_POST['blood_group'] ?? '');
    $aadhaar_number = sanitize($_POST['aadhaar_number'] ?? '');
    $pan_number = sanitize($_POST['pan_number'] ?? '');
    $emergency_contact_name = sanitize($_POST['emergency_contact_name'] ?? '');
    $emergency_contact_relation = sanitize($_POST['emergency_contact_relation'] ?? '');
    $emergency_contact_number = sanitize($_POST['emergency_contact_number'] ?? '');
    $house_no = sanitize($_POST['house_no'] ?? '');
    $street = sanitize($_POST['street'] ?? '');
    $area = sanitize($_POST['area'] ?? '');
    $city = sanitize($_POST['city'] ?? '');
    $district = sanitize($_POST['district'] ?? '');
    $state = sanitize($_POST['state'] ?? '');
    $pincode = sanitize($_POST['pincode'] ?? '');
    $live_photo = $_POST['live_photo'] ?? '';

    if (!$first_name || !$last_name || !$mobile || !$email || !$password || !$confirm_password || !$age || !$gender || !$blood_group || !$aadhaar_number || !$pan_number || !$emergency_contact_name || !$emergency_contact_relation || !$emergency_contact_number || !$house_no || !$street || !$area || !$city || !$district || !$state || !$pincode || !$live_photo) {
        flash('error', 'Please fill all fields and capture the live photo.');
        header('Location: register.php');
        exit;
    }

    if ($password !== $confirm_password) {
        flash('error', 'Passwords do not match.');
        header('Location: register.php');
        exit;
    }

    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        flash('error', 'Please enter a valid 10 digit mobile number.');
        header('Location: register.php');
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Please enter a valid email address.');
        header('Location: register.php');
        exit;
    }

    if (!preg_match('/^[0-9]{12}$/', $aadhaar_number)) {
        flash('error', 'Please enter a valid 12 digit Aadhaar number.');
        header('Location: register.php');
        exit;
    }

    if (!preg_match('/^[A-Z0-9]{10}$/', strtoupper($pan_number))) {
        flash('error', 'Please enter a valid PAN number.');
        header('Location: register.php');
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
    INSERT INTO employees (
        first_name,
        last_name,
        mobile,
        email,
        password,
        age,
        gender,
        blood_group,
        aadhaar_number,
        pan_number,
        emergency_contact_name,
        emergency_contact_relation,
        emergency_contact_number,
        house_no,
        street,
        area,
        city,
        district,
        state,
        pincode,
        live_photo,
        status,
        created_at,
        updated_at
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW()
    )
");

    $stmt->execute([
        $first_name,
        $last_name,
        $mobile,
        $email,
        $passwordHash,
        $age,
        $gender,
        $blood_group,
        $aadhaar_number,
        strtoupper($pan_number),
        $emergency_contact_name,
        $emergency_contact_relation,
        $emergency_contact_number,
        $house_no,
        $street,
        $area,
        $city,
        $district,
        $state,
        $pincode,
        $live_photo,
        'Inactive'
    ]);

    flash('message', 'Registration submitted successfully. Your account will be approved by the administrator.');
    header('Location: register.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Registration</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f7fb;
        }

        .camera-box {
            border: 1px solid #dee2e6;
            padding: 12px;
            border-radius: 0.5rem;
            background: #fff;
        }

        video,
        canvas {
            width: 100%;
            max-height: 360px;
            border-radius: 0.5rem;
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="h4">Employee Registration</h2>
                        <p class="text-muted">Complete the form and capture a live photo to submit your registration.</p>
                    </div>
                    <a href="index.php" class="btn btn-secondary">Back to Home</a>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" id="registrationForm">
                    <div class="row g-3">
                        <div class="col-12">
                            <h5>Personal Information</h5>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control" name="first_name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" name="last_name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Mobile Number</label>
                            <input type="tel" class="form-control" name="mobile" pattern="[0-9]{10}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Age</label>
                            <input type="number" min="18" max="100" class="form-control" name="age" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Gender</label>
                            <select class="form-select" name="gender" required>
                                <option value="">Choose...</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Blood Group</label>
                            <select class="form-select" name="blood_group" required>
                                <option value="">Choose...</option>
                                <option>A+</option>
                                <option>A-</option>
                                <option>B+</option>
                                <option>B-</option>
                                <option>O+</option>
                                <option>O-</option>
                                <option>AB+</option>
                                <option>AB-</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Aadhaar Card Number</label>
                            <input type="text" class="form-control" name="aadhaar_number" pattern="[0-9]{12}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">PAN Card Number</label>
                            <input type="text" class="form-control" name="pan_number" pattern="[A-Za-z0-9]{10}" required>
                        </div>
                        <div class="col-12">
                            <h5 class="mt-4">Emergency Contact</h5>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Contact Person Name</label>
                            <input type="text" class="form-control" name="emergency_contact_name" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Relationship</label>
                            <input type="text" class="form-control" name="emergency_contact_relation" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Emergency Contact Number</label>
                            <input type="tel" class="form-control" name="emergency_contact_number" pattern="[0-9]{10}" required>
                        </div>
                        <div class="col-12">
                            <h5 class="mt-4">Address Details</h5>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Door / House Number</label>
                            <input type="text" class="form-control" name="house_no" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Street</label>
                            <input type="text" class="form-control" name="street" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Area / Locality</label>
                            <input type="text" class="form-control" name="area" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control" name="city" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">District</label>
                            <input type="text" class="form-control" name="district" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">State</label>
                            <input type="text" class="form-control" name="state" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Pincode</label>
                            <input type="text" class="form-control" name="pincode" pattern="[0-9]{6}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" name="confirm_password" required>
                        </div>
                        <div class="col-12">
                            <h5 class="mt-4">Identity Verification</h5>
                        </div>
                        <div class="col-12">
                            <div class="camera-box">
                                <div class="mb-3">
                                    <video id="video" autoplay playsinline></video>
                                </div>
                                <div class="mb-3">
                                    <button type="button" class="btn btn-primary me-2" id="captureButton">Capture Live Photo</button>
                                    <button type="button" class="btn btn-outline-secondary" id="resetCamera">Reset</button>
                                </div>
                                <div class="mb-3">
                                    <canvas id="canvas" class="d-none"></canvas>
                                    <img id="preview" class="img-fluid rounded d-none" alt="Captured photo preview">
                                </div>
                                <input type="hidden" name="live_photo" id="livePhotoInput">
                                <small class="text-muted">A live photo capture is mandatory. Uploading an existing image is not allowed.</small>
                            </div>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-success">Submit Registration</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        const video = document.querySelector('#video');
        const canvas = document.querySelector('#canvas');
        const preview = document.querySelector('#preview');
        const captureButton = document.querySelector('#captureButton');
        const resetButton = document.querySelector('#resetCamera');
        const livePhotoInput = document.querySelector('#livePhotoInput');
        const registrationForm = document.querySelector('#registrationForm');

        async function startCamera() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: 'user'
                    },
                    audio: false
                });
                video.srcObject = stream;
            } catch (error) {
                alert('Unable to access the camera. Please allow camera permissions and refresh.');
            }
        }

        captureButton.addEventListener('click', () => {
            if (!video.srcObject) {
                return;
            }
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
            const imageData = canvas.toDataURL('image/png');
            livePhotoInput.value = imageData;
            preview.src = imageData;
            preview.classList.remove('d-none');
        });

        resetButton.addEventListener('click', () => {
            livePhotoInput.value = '';
            preview.src = '';
            preview.classList.add('d-none');
        });

        registrationForm.addEventListener('submit', (event) => {
            if (!livePhotoInput.value) {
                event.preventDefault();
                alert('Please capture a live photo before submitting.');
            }
        });

        startCamera();
    </script>
</body>

</html>