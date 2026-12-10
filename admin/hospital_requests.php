
<?php
require '../config.php';
require_role('admin');

// Fetch pending hospital requests
$stmt = $pdo->query("
    SELECT id, hospital_name, email, phone, address, city,
           registration_no, hospital_type, admin_name, created_at
    FROM hospital_requests
    WHERE status = 'pending'
    ORDER BY created_at DESC
");

$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
$totalRequests = count($requests);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Hospital Registration Requests | VMS</title>

<link rel="icon" type="image/svg+xml" href="<?= BASE ?>/assets/favicon.svg">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
:root {
    --ocean: #087f8c;
    --navy: #102f46;
    --green: #159b70;
    --light: #eef8fa;
}

body {
    background: linear-gradient(135deg, #eef8fa, #f5fbf8);
    font-family: Arial, sans-serif;
    color: var(--navy);
}

.header {
    background: linear-gradient(120deg, var(--navy), var(--ocean));
    color: white;
    padding: 35px;
    border-radius: 18px;
    margin-bottom: 30px;
    box-shadow: 0 8px 25px rgba(16,47,70,.15);
}

.header h2 {
    font-weight: 700;
}

.request-count {
    background: white;
    color: var(--ocean);
    padding: 7px 15px;
    border-radius: 30px;
    font-weight: bold;
}

.hospital-card {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,.07);
    transition: .3s ease;
}

.hospital-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 28px rgba(0,0,0,.12);
}

.hospital-title {
    color: var(--ocean);
    font-weight: 700;
}

.info-label {
    color: #647987;
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
}

.info-value {
    font-weight: 600;
    color: var(--navy);
    overflow-wrap: anywhere;
}

.status-pending {
    background: #fff3cd;
    color: #946200;
    padding: 7px 13px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: bold;
}

.btn-approve {
    background: var(--green);
    color: white;
    border: none;
}

.btn-approve:hover {
    background: #087f58;
    color: white;
}

.btn-reject {
    background: #dc3545;
    color: white;
    border: none;
}

.btn-reject:hover {
    background: #b02a37;
    color: white;
}

.btn-dashboard {
    background: white;
    color: var(--navy);
    font-weight: 600;
    border-radius: 9px;
}

.btn-dashboard:hover {
    background: #e4f5f6;
    color: var(--ocean);
}

.empty-box {
    background: white;
    padding: 55px 20px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 5px 20px rgba(0,0,0,.05);
}

.empty-box .bi {
    color: var(--ocean);
    font-size: 3rem;
}
</style>
</head>

<body>

<div class="container py-5">

    <div class="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

            <div>
                <h2><i class="bi bi-hospital me-2" aria-hidden="true"></i>Hospital Registration Requests</h2>
                <p class="mb-0">
                    Review and manage hospital registration applications.
                </p>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="request-count">
                    <?= $totalRequests ?> Pending
                </span>

               <a href="<?= BASE ?>/admin/dashboard.php" class="btn btn-dashboard">
    <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Dashboard
</a>
            </div>

        </div>
    </div>

    <?php if (!empty($_GET['error'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            Hospital request <?= htmlspecialchars($_GET['success']) ?> successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!$requests): ?>

        <div class="empty-box">
            <i class="bi bi-clipboard2-check" aria-hidden="true"></i>
            <h4 class="text-success mt-3">No Pending Requests</h4>
            <p class="text-muted mb-0">
                All hospital registration requests have been processed.
            </p>
        </div>

    <?php else: ?>

        <?php foreach ($requests as $h): ?>

            <div class="card hospital-card mb-4">
                <div class="card-body p-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

                        <h4 class="hospital-title mb-0">
                            <i class="bi bi-hospital me-2" aria-hidden="true"></i><?= htmlspecialchars($h['hospital_name']) ?>
                        </h4>

                        <span class="status-pending">
                            <i class="bi bi-hourglass-split me-1" aria-hidden="true"></i>Pending Approval
                        </span>

                    </div>

                    <div class="row g-4">

                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="info-label">Email Address</div>
                                <div class="info-value">
                                    <?= htmlspecialchars($h['email']) ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="info-label">Phone Number</div>
                                <div class="info-value">
                                    <?= htmlspecialchars($h['phone']) ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="info-label">City</div>
                                <div class="info-value">
                                    <?= htmlspecialchars($h['city']) ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="info-label">Address</div>
                                <div class="info-value">
                                    <?= nl2br(htmlspecialchars($h['address'])) ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">

                            <div class="mb-3">
                                <div class="info-label">Registration Number</div>
                                <div class="info-value">
                                    <?= !empty($h['registration_no'])
                                        ? htmlspecialchars($h['registration_no'])
                                        : 'Not Assigned Yet' ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="info-label">Hospital Type</div>
                                <div class="info-value">
                                    <?= htmlspecialchars($h['hospital_type']) ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="info-label">Administrator Name</div>
                                <div class="info-value">
                                    <?= htmlspecialchars($h['admin_name']) ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="info-label">Submitted Date</div>
                                <div class="info-value">
                                    <?= htmlspecialchars($h['created_at']) ?>
                                </div>
                            </div>

                        </div>
                    </div>

                    <hr>

                    <form action="hospital_approve.php"
                          method="POST"
                          class="d-flex flex-wrap gap-3">
                        <?= csrf() ?>

                        <input type="hidden"
                               name="id"
                               value="<?= (int)$h['id'] ?>">

                        <button type="submit"
                                name="action"
                                value="approve"
                                class="btn btn-approve px-4"
                                onclick="return confirm('Are you sure you want to approve this hospital?')">

                            <i class="bi bi-check-circle me-1" aria-hidden="true"></i>Approve Hospital

                        </button>

                        <button type="submit"
                                name="action"
                                value="reject"
                                class="btn btn-reject px-4"
                                onclick="return confirm('Are you sure you want to reject this hospital?')">

                            <i class="bi bi-x-circle me-1" aria-hidden="true"></i>Reject Request

                        </button>

                    </form>

                </div>
            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
