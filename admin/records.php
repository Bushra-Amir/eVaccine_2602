
<?php
require '../config.php';
require_role('admin');

page_open('Vaccination Records', 'admin', 'Vaccination Records');

// Fetch all patient vaccination appointments
$stmt = $pdo->query("
    SELECT
        a.*,
        c.full_name AS child_name,
        u.name AS patient,
        v.name AS vaccine,
        h.name AS hospital
    FROM appointments a
    JOIN users u ON u.id = a.user_id
    JOIN vaccines v ON v.id = a.vaccine_id
    LEFT JOIN children c ON c.id = a.child_id
    JOIN hospitals h ON h.id = a.hospital_id
    ORDER BY a.appt_date DESC
");

$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card">
    <h2>Vaccination Records</h2>

    <p>Total Appointments: <strong>
        <?= count($records) ?>
    </strong></p>

    <div class="table-responsive">
        <table class="table table-sm align-middle">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Patient</th>
                    <th>For</th>
                    <th>Vaccine</th>
                    <th>Hospital</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
            <?php if ($records): ?>

                <?php foreach ($records as $r): ?>
                    <tr>
                        <td><?= e($r['appt_date']) ?></td>

                        <td><?= e($r['patient']) ?></td>

                        <td><?= e($r['child_name'] ?: 'Self') ?></td>

                        <td><?= e($r['vaccine']) ?></td>

                        <td><?= e($r['hospital']) ?></td>

                        <td>
                            <?= e($r['status']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">
                        No vaccination records found.
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php page_close('admin'); ?>
