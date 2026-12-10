
<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

if (!csrf_ok()) {
    http_response_code(403);
    exit('Security verification failed. Please reload the form and try again.');
}

// Hospital details
$name = trim($_POST['hospital_name'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$city = trim($_POST['city'] ?? '');
$type = trim($_POST['hospital_type'] ?? '');
$admin = trim($_POST['admin_name'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

$imagePath = null;
$uploadedFilePath = null;

// Validate required fields
if (
    !$name ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !$phone ||
    !preg_match('/^\d{11}$/', $phone) ||
    !$address ||
    !$city ||
    !$type ||
    !$admin ||
    strlen($name) > 150 ||
    strlen($email) > 150 ||
    strlen($city) > 100 ||
    strlen($type) > 100 ||
    strlen($admin) > 150
) {
    exit('Please complete all required fields.');
}

// Validate password
if (strlen($password) < 8) {
    exit('Password must be at least 8 characters.');
}

if ($password !== $confirm) {
    exit('Passwords do not match.');
}

try {

    // Check duplicate email
    $check = $pdo->prepare("
        SELECT id FROM hospital_requests WHERE email = ?
        UNION ALL
        SELECT id FROM users WHERE email = ?
        LIMIT 1
    ");

    $check->execute([$email, $email]);

    if ($check->fetch()) {
        exit('This hospital email is already registered.');
    }

    // ==================================
    // HOSPITAL IMAGE UPLOAD
    // ==================================

    if (isset($_FILES['hospital_image']) &&
        $_FILES['hospital_image']['error'] !== UPLOAD_ERR_NO_FILE) {

        $file = $_FILES['hospital_image'];

        // Check upload error
        if ($file['error'] !== UPLOAD_ERR_OK) {
            exit('Hospital image upload failed. Please try again.');
        }

        // Maximum size: 3 MB
        if ($file['size'] > 3 * 1024 * 1024) {
            exit('Hospital image must be less than 3 MB.');
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            exit('Invalid image upload.');
        }

        // Verify actual image MIME type
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mime])) {
            exit('Only JPG, JPEG, PNG and WEBP images are allowed.');
        }

        // Verify image contents
        $imageInfo = getimagesize($file['tmp_name']);

        if ($imageInfo === false) {
            exit('The uploaded file is not a valid image.');
        }

        // Create upload folder if it does not exist
        $uploadDirectory = __DIR__ . '/assets/uploads/hospitals/';

        if (
            !is_dir($uploadDirectory) &&
            !mkdir($uploadDirectory, 0755, true)
        ) {
            exit('Could not create hospital image folder.');
        }

        // Generate a unique filename
        $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];

        $destination = $uploadDirectory . $fileName;

        // Save image
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            exit('Could not save hospital image.');
        }

        $uploadedFilePath = $destination;

        // Store relative path in database
        $imagePath = 'assets/uploads/hospitals/' . $fileName;
    }

    // ==================================
    // SAVE HOSPITAL REQUEST
    // ==================================

    // Hash password
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
        INSERT INTO hospital_requests
        (
            hospital_name,
            email,
            phone,
            address,
            city,
            registration_no,
            hospital_type,
            admin_name,
            password,
            image_path,
            status
        )
        VALUES (?, ?, ?, ?, ?, NULL, ?, ?, ?, ?, 'pending')
    ");

    $stmt->execute([
        $name,
        $email,
        $phone,
        $address,
        $city,
        $type,
        $admin,
        $hash,
        $imagePath
    ]);

    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Registration Submitted</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="icon" type="image/svg+xml" href="<?= BASE ?>/assets/favicon.svg">

        <link rel="stylesheet"
              href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

        <style>
            body {
                min-height: 100vh;
                display: flex;
                align-items: center;
                background: linear-gradient(135deg,#e8f8f8,#eaf2ff);
                font-family: Arial,sans-serif;
            }

            .success-card {
                max-width: 550px;
                margin: 30px auto;
                padding: 40px;
                background: white;
                border-radius: 20px;
                text-align: center;
                box-shadow: 0 10px 35px rgba(0,0,0,.10);
            }

            .success-icon {
                width: 75px;
                height: 75px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: auto;
                background: #e3f8ef;
                color: #159b70;
                border-radius: 50%;
                font-size: 42px;
                font-weight: bold;
            }

            .btn-home {
                background: #087f8c;
                color: white;
                padding: 12px 25px;
                border-radius: 9px;
                text-decoration: none;
                display: inline-block;
                transition: .3s;
            }

            .btn-home:hover {
                background: #07536b;
                color: white;
                transform: translateY(-2px);
            }
        </style>
    </head>

    <body>

        <div class="container">
            <div class="success-card">

                <div class="success-icon">✓</div>

                <h2 class="text-success mt-4">
                    Registration Submitted!
                </h2>

                <p class="text-muted mt-3">
                    Your hospital registration has been submitted successfully.
                </p>

                <div class="alert alert-info mt-4">
                    <strong>Approval Pending</strong><br>
                    Your registration is waiting for administrator approval.
                    Your hospital registration number will be generated after approval.
                </div>

                <p class="text-muted">
                    After approval, your hospital's vaccines and doctors
                    can be managed separately by the administrator.
                </p>

                <?php if ($imagePath): ?>
                    <p class="text-success small">
                        <i class="fa-solid fa-image me-1"></i>
                        Hospital picture uploaded successfully.
                    </p>
                <?php endif; ?>

                <div class="d-flex justify-content-center gap-3 flex-wrap mt-3">

                    <a href="index.php" class="btn-home">
                        <i class="fa-solid fa-house me-2"></i>
                        Back to Home
                    </a>

                    <a href="hospital_register.php" class="btn-home">
                        <i class="fa-solid fa-hospital me-2"></i>
                        Back to Registration
                    </a>

                </div>

            </div>
        </div>

    </body>
    </html>

    <?php

} catch (Throwable $e) {

    // Remove uploaded image if database insertion fails
    if ($uploadedFilePath && file_exists($uploadedFilePath)) {
        unlink($uploadedFilePath);
    }

    error_log($e->getMessage());

    http_response_code(500);

    exit(
        'Registration could not be completed. ' .
        'Please check the database setup.'
    );
}
