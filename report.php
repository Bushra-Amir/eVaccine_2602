
<?php
require 'config.php';

$role = $_SESSION['role'] ?? '';
if ($role === '') {
    header('Location: ' . BASE . '/login.php');
    exit;
}
if (!in_array($role, ['admin', 'patient'], true)) {
    http_response_code(403);
    exit('Access denied.');
}

$id = (int)($_GET['child'] ?? 0);
$sql = 'SELECT c.*, u.name guardian, u.email gemail, u.phone gphone
        FROM children c
        JOIN users u ON u.id = c.user_id
        WHERE c.id = ?';
$params = [$id];

if ($role === 'patient') {
    $sql .= ' AND c.user_id = ?';
    $params[] = (int)$_SESSION['uid'];
}

$childQuery = $pdo->prepare($sql);
$childQuery->execute($params);
$child = $childQuery->fetch();

if (!$child) {
    http_response_code(404);
    exit('Child record not found.');
}

$familyQuery = $pdo->prepare('SELECT * FROM family WHERE user_id = ?');
$familyQuery->execute([(int)$child['user_id']]);
$family = $familyQuery->fetch() ?: [];

$recordsQuery = $pdo->prepare("
    SELECT a.*, v.name vaccine, v.age_group, h.name hospital,
           d.name doctor, d.designation doctor_designation
    FROM appointments a
    JOIN vaccines v ON v.id = a.vaccine_id
    JOIN hospitals h ON h.id = a.hospital_id
    LEFT JOIN doctors d ON d.id = a.doctor_id
    WHERE a.child_id = ?
    ORDER BY a.appt_date, a.appt_time
");
$recordsQuery->execute([$id]);
$records = $recordsQuery->fetchAll();

$completed = array_filter($records, fn($record) => $record['status'] === 'Completed');
$upcoming = array_filter($records, fn($record) => in_array($record['status'], ['Pending', 'Approved'], true));

$routineVaccines = $pdo->query("
    SELECT name FROM vaccines
    WHERE category = 'Routine (EPI)'
    ORDER BY id
")->fetchAll(PDO::FETCH_COLUMN);

$missing = array_diff($routineVaccines, array_column($completed, 'vaccine'));

$reportNumber = 'VMS-' . str_pad((string)$id, 5, '0', STR_PAD_LEFT) . '-' . date('Ymd');

function report_table(array $values) {
    $html = '<div class="table-responsive"><table class="table table-sm table-bordered align-middle report-kv"><tbody>';
    $entries = array_chunk($values, 2, true);

    foreach ($entries as $row) {
        $html .= '<tr>';
        foreach ($row as $label => $value) {
            $html .= '<th scope="row">' . e($label) . '</th><td>' .
                e($value !== null && $value !== '' ? $value : '—') . '</td>';
        }
        if (count($row) === 1) {
            $html .= '<th></th><td></td>';
        }
        $html .= '</tr>';
    }

    return $html . '</tbody></table></div>';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>Vaccination Report - <?= e($child['full_name']) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="icon" type="image/svg+xml" href="<?= BASE ?>/assets/favicon.svg">

    <link rel="stylesheet" href="<?= BASE ?>/assets/style.css?v=19">

    <link rel="stylesheet" href="<?= BASE ?>/assets/report.css?v=3">
</head>

<body class="rp">

    <div class="container-fluid report-toolbar noprint d-flex flex-wrap align-items-center justify-content-between gap-3">

        <a class="report-brand" href="<?= BASE ?>/index.php">
            <?= logo() ?>
        </a>

        <div class="d-flex flex-wrap align-items-center gap-2">

            <!-- Existing Save / Print Button -->
            <button class="btn" type="button" onclick="window.print()">
                <i class="fa-solid fa-download"></i>
                Save / Print report
            </button>

            <!-- NEW Download PDF Button -->
            <button class="btn" type="button" onclick="downloadReport()">
                <i class="fa-solid fa-file-pdf"></i>
                Download PDF
            </button>

            <a class="btn out" href="<?= BASE ?>/<?= $role ?>/children.php">
                Back to children
            </a>

        </div>
    </div>


    <main class="sheet container-fluid">

        <header class="row align-items-center report-heading">

            <div class="col-12 col-md-8">

                <span class="patient-kicker">CHILD HEALTH RECORD</span>

                <h1>Vaccination Report</h1>

                <p>Vaccination Management System</p>

            </div>

            <div class="col-12 col-md-4 report-meta">

                <strong>Report No:</strong> <?= e($reportNumber) ?><br>

                <strong>Date:</strong> <?= e(date('d M Y')) ?>

            </div>

        </header>


        <!-- CHILD DETAILS -->

        <section class="report-section">

            <h2>Child details</h2>

            <?= report_table([
                'Full name' => $child['full_name'],
                'Gender' => $child['gender'],
                'Date of birth' => $child['dob'],
                'Age' => age($child['dob']),
                'Place of birth' => $child['birth_place'],
                'Birth certificate / B-Form' => $child['birth_cert_no'],
                'Blood group' => $child['blood_group'],
                'Birth weight' => $child['birth_weight'] ? $child['birth_weight'] . ' kg' : '',
                'Delivery type' => $child['delivery_type'],
                'Allergies' => $child['allergies'],
                'Medical conditions' => $child['medical_conditions'],
                'Notes' => $child['notes']
            ]) ?>

        </section>


        <!-- PARENT AND FAMILY DETAILS -->

        <section class="report-section">

            <h2>Parent and family details</h2>

            <?= report_table([
                'Father / guardian' => $family['father_name'] ?? '',
                'Father CNIC' => $family['father_cnic'] ?? '',
                'Father occupation' => $family['father_occupation'] ?? '',
                'Father phone' => $family['father_phone'] ?? '',
                'Mother' => $family['mother_name'] ?? '',
                'Mother CNIC' => $family['mother_cnic'] ?? '',
                'Mother occupation' => $family['mother_occupation'] ?? '',
                'Mother phone' => $family['mother_phone'] ?? '',
                'Address' => trim(($family['address'] ?? '') . ' ' . ($family['city'] ?? '')),
                'Family members' => $family['family_members'] ?? '',
                'Emergency contact' => trim(($family['emergency_name'] ?? '') . ' ' . ($family['emergency_relation'] ?? '')),
                'Emergency phone' => $family['emergency_phone'] ?? '',
                'Siblings / others' => $family['siblings'] ?? '',
                'Account holder' => $child['guardian'] . ' / ' . $child['gemail']
            ]) ?>

        </section>


        <!-- VACCINATION SUMMARY -->

        <section class="report-section">

            <h2>Vaccination summary</h2>

            <div class="row g-3 report-summary">

                <div class="col-12 col-sm-4">
                    <div class="report-summary-card">
                        <strong><?= count($completed) ?></strong>
                        <span>Completed</span>
                    </div>
                </div>

                <div class="col-12 col-sm-4">
                    <div class="report-summary-card">
                        <strong><?= count($upcoming) ?></strong>
                        <span>Upcoming</span>
                    </div>
                </div>

                <div class="col-12 col-sm-4">
                    <div class="report-summary-card">
                        <strong><?= count($missing) ?></strong>
                        <span>Routine vaccines not yet recorded</span>
                    </div>
                </div>

            </div>

        </section>


        <!-- VACCINATION RECORD -->

        <section class="report-section">

            <h2>Vaccination record</h2>

            <div class="table-responsive">

                <table class="table table-sm table-striped align-middle report-record">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Vaccine</th>
                            <th>Recommended age</th>
                            <th>Hospital</th>
                            <th>Vaccinated by</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($records as $index => $record): ?>

                        <tr>

                            <td><?= $index + 1 ?></td>

                            <td><?= e($record['vaccine']) ?></td>

                            <td><?= e($record['age_group']) ?></td>

                            <td><?= e($record['hospital']) ?></td>

                            <td>
                                <?= e(trim(($record['doctor'] ?? '') . ' ' . (!empty($record['doctor_designation']) ? '(' . $record['doctor_designation'] . ')' : '')) ?: '—') ?>
                            </td>

                            <td><?= e(date('d M Y', strtotime($record['appt_date']))) ?></td>

                            <td><?= e($record['status']) ?></td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (!$records): ?>

                        <tr>
                            <td colspan="7">No vaccination records yet.</td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <?php if ($missing): ?>

                <h3 class="h5 mt-4">
                    Routine (EPI) vaccines not yet recorded
                </h3>

                <p><?= e(implode(', ', $missing)) ?></p>

            <?php endif; ?>

        </section>


        <!-- SIGNATURES -->

        <div class="row g-3 report-signatures">

            <div class="col-12 col-sm-6">
                <div>Parent / Guardian signature</div>
            </div>

            <div class="col-12 col-sm-6">
                <div>Doctor / Hospital stamp</div>
            </div>

        </div>

        <p class="report-footnote">
            System-generated report. Verify with the vaccinating hospital before official use.
        </p>

    </main>


    <!-- HTML2PDF LIBRARY -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>


    <!-- DOWNLOAD PDF FUNCTION -->

    <script>

    function downloadReport() {

        const element = document.querySelector('.sheet');

        const options = {

            margin: 8,

            filename: 'Vaccination_Report_<?= (int)$id ?>.pdf',

            image: {
                type: 'jpeg',
                quality: 0.98
            },

            html2canvas: {
                scale: 2,
                useCORS: true,
                logging: false
            },

            jsPDF: {
                unit: 'mm',
                format: 'a4',
                orientation: 'portrait'
            },

            pagebreak: {
                mode: ['css', 'legacy']
            }

        };

        html2pdf()
            .set(options)
            .from(element)
            .save();

    }

    </script>

</body>
</html>
```