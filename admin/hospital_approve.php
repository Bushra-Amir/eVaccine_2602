
<?php
require dirname(__DIR__) . '/config.php';
require_role('admin');

// Allow POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: hospital_requests.php?error=' . urlencode('Invalid request method.'));
    exit;
}

// Validate CSRF token
if (!csrf_ok()) {
    header('Location: hospital_requests.php?error=' . urlencode('Security verification failed. Please try again.'));
    exit;
}

// Get form values
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$action = $_POST['action'] ?? '';

if (!$id || !in_array($action, ['approve', 'reject'], true)) {
    header('Location: hospital_requests.php?error=' . urlencode('Invalid hospital request.'));
    exit;
}

try {

    $pdo->beginTransaction();

    // Get pending request, including uploaded image path
    $stmt = $pdo->prepare("
        SELECT *
        FROM hospital_requests
        WHERE id = ? AND status = 'pending'
        FOR UPDATE
    ");

    $stmt->execute([$id]);
    $hospital = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$hospital) {
        throw new Exception('Hospital request not found or already processed.');
    }

    // REJECT REQUEST
    if ($action === 'reject') {

        $stmt = $pdo->prepare("
            UPDATE hospital_requests
            SET status = 'rejected'
            WHERE id = ?
        ");

        $stmt->execute([$id]);

        $pdo->commit();

        header('Location: hospital_requests.php?success=rejected');
        exit;
    }

    // APPROVE REQUEST

    // Check duplicate email
    $stmt = $pdo->prepare("
        SELECT id FROM users WHERE email = ? LIMIT 1
    ");

    $stmt->execute([$hospital['email']]);

    if ($stmt->fetch()) {
        throw new Exception('This email already exists in users.');
    }

    // Generate registration number
    $registrationNo = 'HOSP-' . date('Y') . '-' .
        str_pad($id, 5, '0', STR_PAD_LEFT);

    // Get uploaded hospital image path
    $imagePath = !empty($hospital['image_path'])
        ? $hospital['image_path']
        : null;

    // Create hospital and save its image path
    $stmt = $pdo->prepare("
        INSERT INTO hospitals
        (
            name,
            city,
            address,
            phone,
            open_time,
            close_time,
            working_days,
            registration_no,
            image_path
        )
        VALUES (?, ?, ?, ?, '09:00:00', '17:00:00',
                'Mon-Sat', ?, ?)
    ");

    $stmt->execute([
        $hospital['hospital_name'],
        $hospital['city'],
        $hospital['address'],
        $hospital['phone'],
        $registrationNo,
        $imagePath
    ]);

    $hospitalId = (int)$pdo->lastInsertId();

    // Add existing vaccines with initial stock
    $stmt = $pdo->prepare("
        INSERT INTO hospital_vaccines
        (hospital_id, vaccine_id, stock)
        SELECT ?, id, 50 FROM vaccines
    ");

    $stmt->execute([$hospitalId]);

    // Create hospital administrator account
    $stmt = $pdo->prepare("
        INSERT INTO users
        (name, email, phone, password, role)
        VALUES (?, ?, ?, ?, 'hospital')
    ");

    $stmt->execute([
        $hospital['admin_name'],
        $hospital['email'],
        $hospital['phone'],
        $hospital['password']
    ]);

    // Update request status
    $stmt = $pdo->prepare("
        UPDATE hospital_requests
        SET status = 'approved',
            registration_no = ?
        WHERE id = ?
    ");

    $stmt->execute([$registrationNo, $id]);

    // Save all changes
    $pdo->commit();

    header('Location: hospital_requests.php?success=approved');
    exit;

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Hospital Approval Error: ' . $e->getMessage());

    header(
        'Location: hospital_requests.php?error=' .
        urlencode($e->getMessage())
    );
    exit;
}
