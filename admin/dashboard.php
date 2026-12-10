
<?php
require '../config.php';
require_role('admin');

/* =========================================
   SAFE COUNT HELPER
========================================= */

$count = function ($sql) use ($pdo) {
    return (int)$pdo->query($sql)->fetchColumn();
};

/* =========================================
   MAIN STATISTICS
========================================= */

$totalPatients = $count("SELECT COUNT(*) FROM users WHERE role='patient'");
$totalChildren = $count("SELECT COUNT(*) FROM children");
$totalHospitals = $count("SELECT COUNT(*) FROM hospitals");
$totalDoctors = $count("SELECT COUNT(*) FROM doctors");
$totalVaccines = $count("SELECT COUNT(*) FROM vaccines");
$totalAppointments = $count("SELECT COUNT(*) FROM appointments");

$totalStock = (int)$pdo->query("
    SELECT COALESCE(SUM(stock), 0)
    FROM hospital_vaccines
")->fetchColumn();

/* =========================================
   APPOINTMENT STATUS STATISTICS
========================================= */

$st = [
    'Completed' => 0,
    'Pending' => 0,
    'Cancelled' => 0
];

foreach ($pdo->query("
    SELECT status, COUNT(*) AS total
    FROM appointments
    GROUP BY status
") as $r) {

    $status = $r['status'];

    if (in_array($status, ['Pending', 'Approved'], true)) {
        $st['Pending'] += (int)$r['total'];

    } elseif ($status === 'Completed') {
        $st['Completed'] += (int)$r['total'];

    } else {
        $st['Cancelled'] += (int)$r['total'];
    }
}

$statusTotal = max(1, array_sum($st));

$completedPercent = round($st['Completed'] / $statusTotal * 100);
$pendingPercent = round($st['Pending'] / $statusTotal * 100);
$cancelledPercent = max(
    0,
    100 - $completedPercent - $pendingPercent
);

/* =========================================
   MONTHLY VACCINATION ANALYTICS
   Last 6 months
========================================= */

$monthly = [];

for ($i = 5; $i >= 0; $i--) {
    $monthDate = new DateTime('first day of this month');
    $monthDate->modify("-$i months");

    $key = $monthDate->format('Y-m');

    $monthly[$key] = [
        'label' => $monthDate->format('M'),
        'total' => 0
    ];
}

$monthlyQuery = $pdo->query("
    SELECT
        DATE_FORMAT(appt_date, '%Y-%m') AS month_key,
        COUNT(*) AS total
    FROM appointments
    WHERE status = 'Completed'
      AND appt_date >= DATE_FORMAT(
          DATE_SUB(CURDATE(), INTERVAL 5 MONTH),
          '%Y-%m-01'
      )
      AND appt_date <= CURDATE()
    GROUP BY DATE_FORMAT(appt_date, '%Y-%m')
");

foreach ($monthlyQuery as $r) {
    if (isset($monthly[$r['month_key']])) {
        $monthly[$r['month_key']]['total'] = (int)$r['total'];
    }
}

$maxMonthly = 1;

foreach ($monthly as $m) {
    $maxMonthly = max($maxMonthly, $m['total']);
}

/* =========================================
   VACCINE STOCK BY VACCINE
========================================= */

$vaccineStock = $pdo->query("
    SELECT
        v.id,
        v.name,
        v.category,
        COALESCE(SUM(hv.stock), 0) AS total_stock,
        COUNT(DISTINCT CASE
            WHEN hv.stock > 0 THEN hv.hospital_id
        END) AS hospital_count

    FROM vaccines v

    LEFT JOIN hospital_vaccines hv
        ON hv.vaccine_id = v.id

    GROUP BY v.id, v.name, v.category

    ORDER BY total_stock ASC, v.name
")->fetchAll();

$lowStock = [];

foreach ($vaccineStock as $v) {
    if ((int)$v['total_stock'] <= 10) {
        $lowStock[] = $v;
    }
}

$lowStockCount = count($lowStock);

/* =========================================
   RECENT APPOINTMENTS
========================================= */

$recent = $pdo->query("
    SELECT
        a.*,
        u.name AS patient,
        v.name AS vaccine

    FROM appointments a

    JOIN users u ON u.id = a.user_id
    JOIN vaccines v ON v.id = a.vaccine_id

    ORDER BY a.id DESC
    LIMIT 6
")->fetchAll();

/* =========================================
   HOSPITAL PERFORMANCE
========================================= */

$hospitalPerformance = $pdo->query("
    SELECT
        h.id,
        h.name,
        h.city,

        (SELECT COUNT(*)
         FROM doctors d
         WHERE d.hospital_id = h.id) AS doctor_count,

        (SELECT COUNT(*)
         FROM hospital_vaccines hv
         WHERE hv.hospital_id = h.id
           AND hv.stock > 0) AS vaccine_count,

        (SELECT COALESCE(SUM(hv.stock), 0)
         FROM hospital_vaccines hv
         WHERE hv.hospital_id = h.id) AS total_stock

    FROM hospitals h
    ORDER BY total_stock DESC, h.name
    LIMIT 5
")->fetchAll();

/* =========================================
   PENDING HOSPITAL REQUESTS
========================================= */

$pendingHospitals = (int)$pdo->query("
    SELECT COUNT(*)
    FROM hospital_requests
    WHERE status = 'pending'
")->fetchColumn();

/* =========================================
   OPEN ADMIN DASHBOARD
========================================= */

page_open('Admin Dashboard', 'admin', 'Dashboard');
?>

<div class="ad-dashboard">

    <!-- WELCOME HEADER -->
    <section class="ad-welcome">
        <div class="ad-welcome-content">
            <span class="ad-eyebrow">EVACCINE ADMINISTRATION</span>

            <h1>Healthcare Overview</h1>

            <p>
                Monitor vaccinations, manage vaccine inventory
                and keep track of hospital performance.
            </p>

            <div class="ad-welcome-actions">
                <a href="appointments.php" class="ad-btn ad-btn-light">
                    <i class="fa-solid fa-calendar-check"></i>
                    Manage Appointments
                </a>

                <a href="hospital_requests.php" class="ad-btn ad-btn-glass">
                    <i class="fa-solid fa-hospital"></i>
                    Hospital Requests
                </a>
            </div>
        </div>

        <div class="ad-welcome-icon">
            <i class="fa-solid fa-shield-heart"></i>
            <span class="ad-orbit ad-orbit-one"></span>
            <span class="ad-orbit ad-orbit-two"></span>
        </div>
    </section>

    <!-- OVERVIEW CARDS -->
    <section class="ad-section">

        <div class="ad-section-heading">
            <div>
                <span class="ad-kicker">SYSTEM OVERVIEW</span>
                <h2>Dashboard Statistics</h2>
            </div>
            <span class="ad-live">
                <span></span> Live database figures
            </span>
        </div>

        <div class="ad-stats-grid">

            <div class="ad-stat-card">
                <div class="ad-stat-icon teal">
                    <i class="fa-solid fa-users"></i>
                </div>
                <span>Total Patients</span>
                <strong><?= $totalPatients ?></strong>
                <small>Registered patients</small>
            </div>

            <div class="ad-stat-card">
                <div class="ad-stat-icon blue">
                    <i class="fa-solid fa-child"></i>
                </div>
                <span>Total Children</span>
                <strong><?= $totalChildren ?></strong>
                <small>Registered child profiles</small>
            </div>

            <div class="ad-stat-card">
                <div class="ad-stat-icon purple">
                    <i class="fa-solid fa-hospital"></i>
                </div>
                <span>Total Hospitals</span>
                <strong><?= $totalHospitals ?></strong>
                <small>Registered hospitals</small>
            </div>

            <div class="ad-stat-card">
                <div class="ad-stat-icon orange">
                    <i class="fa-solid fa-user-doctor"></i>
                </div>
                <span>Total Doctors</span>
                <strong><?= $totalDoctors ?></strong>
                <small>Hospital doctors</small>
            </div>

            <div class="ad-stat-card">
                <div class="ad-stat-icon pink">
                    <i class="fa-solid fa-syringe"></i>
                </div>
                <span>Vaccine Types</span>
                <strong><?= $totalVaccines ?></strong>
                <small>Registered vaccines</small>
            </div>

            <div class="ad-stat-card">
                <div class="ad-stat-icon green">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <span>Total Doses</span>
                <strong><?= number_format($totalStock) ?></strong>
                <small>Across all hospitals</small>
            </div>

        </div>
    </section>

    <!-- ALERTS -->
    <section class="ad-section">

        <div class="ad-section-heading">
            <div>
                <span class="ad-kicker">ATTENTION CENTER</span>
                <h2>Alerts & Notifications</h2>
            </div>
        </div>

        <div class="ad-alert-grid">

            <div class="ad-alert-card warning">
                <div class="ad-alert-icon">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>

                <div>
                    <strong><?= $lowStockCount ?> Low Stock Vaccines</strong>
                    <p>Vaccines with 10 or fewer doses across hospitals.</p>
                </div>

                <a href="#ad-stock" aria-label="View low stock vaccines">
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="ad-alert-card info">
                <div class="ad-alert-icon">
                    <i class="fa-solid fa-hospital-user"></i>
                </div>

                <div>
                    <strong><?= $pendingHospitals ?> Pending Hospital Requests</strong>
                    <p>Hospital registrations waiting for admin review.</p>
                </div>

                <a href="hospital_requests.php" aria-label="Review hospital requests">
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

        </div>
    </section>

    <!-- ANALYTICS -->
    <section class="ad-section">

        <div class="ad-section-heading">
            <div>
                <span class="ad-kicker">PERFORMANCE REPORT</span>
                <h2>Vaccination Analytics</h2>
            </div>
        </div>

        <div class="ad-analytics-grid">

            <!-- MONTHLY CHART -->
            <div class="ad-panel ad-monthly-panel">

                <div class="ad-panel-heading">
                    <div>
                        <h3>Monthly Completed Vaccinations</h3>
                        <p>Last six months</p>
                    </div>

                    <span class="ad-panel-icon">
                        <i class="fa-solid fa-chart-column"></i>
                    </span>
                </div>

                <div class="ad-chart">

                    <?php foreach ($monthly as $m):
                        $height = max(
                            5,
                            round($m['total'] / $maxMonthly * 100)
                        );
                    ?>

                    <div class="ad-chart-column">

                        <div class="ad-chart-value">
                            <?= $m['total'] ?>
                        </div>

                        <div class="ad-chart-track">
                            <div
                                class="ad-chart-bar"
                                style="height:<?= $height ?>%"
                                title="<?= $m['total'] ?> completed vaccinations"
                            ></div>
                        </div>

                        <span><?= e($m['label']) ?></span>

                    </div>

                    <?php endforeach; ?>

                </div>

                <div class="ad-chart-footer">
                    <span>
                        <i class="fa-solid fa-circle"></i>
                        Completed appointments
                    </span>
                    <strong><?= $st['Completed'] ?> Total</strong>
                </div>

            </div>

            <!-- APPOINTMENT STATUS -->
            <div class="ad-panel">

                <div class="ad-panel-heading">
                    <div>
                        <h3>Appointment Status</h3>
                        <p>Overall appointment breakdown</p>
                    </div>

                    <span class="ad-panel-icon">
                        <i class="fa-solid fa-chart-pie"></i>
                    </span>
                </div>

                <div class="ad-donut-wrap">

                    <div
                        class="ad-donut"
                        style="background:conic-gradient(
                            #0e9f8f 0 <?= $completedPercent ?>%,
                            #f2a93b <?= $completedPercent ?>% <?= $completedPercent + $pendingPercent ?>%,
                            #e15b68 <?= $completedPercent + $pendingPercent ?>% 100%
                        )"
                    >
                        <div>
                            <strong><?= $totalAppointments ?></strong>
                            <small>Appointments</small>
                        </div>
                    </div>

                </div>

                <div class="ad-status-legend">

                    <div>
                        <span class="ad-legend-dot completed"></span>
                        Completed
                        <strong><?= $st['Completed'] ?></strong>
                    </div>

                    <div>
                        <span class="ad-legend-dot pending"></span>
                        Pending
                        <strong><?= $st['Pending'] ?></strong>
                    </div>

                    <div>
                        <span class="ad-legend-dot cancelled"></span>
                        Cancelled
                        <strong><?= $st['Cancelled'] ?></strong>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- VACCINE STOCK -->
    <section class="ad-section" id="ad-stock">

        <div class="ad-section-heading">
            <div>
                <span class="ad-kicker">INVENTORY MANAGEMENT</span>
                <h2>Vaccine Stock Monitoring</h2>
                <p>Available doses across registered hospitals.</p>
            </div>

            <a href="vaccines.php" class="ad-text-link">
                Manage Vaccines <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="ad-panel ad-stock-panel">

            <div class="ad-table-wrap">
                <table class="ad-table">

                    <thead>
                        <tr>
                            <th>Vaccine</th>
                            <th>Category</th>
                            <th>Available Doses</th>
                            <th>Hospitals</th>
                            <th>Stock Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($vaccineStock): ?>

                        <?php foreach ($vaccineStock as $v): ?>

                            <?php
                            $stock = (int)$v['total_stock'];

                            if ($stock <= 10) {
                                $stockClass = 'low';
                                $stockLabel = 'Low Stock';
                            } elseif ($stock <= 50) {
                                $stockClass = 'medium';
                                $stockLabel = 'Limited';
                            } else {
                                $stockClass = 'good';
                                $stockLabel = 'Available';
                            }
                            ?>

                            <tr>

                                <td>
                                    <div class="ad-vaccine-name">
                                        <span>
                                            <i class="fa-solid fa-syringe"></i>
                                        </span>
                                        <strong><?= e($v['name']) ?></strong>
                                    </div>
                                </td>

                                <td><?= e($v['category']) ?></td>

                                <td>
                                    <strong><?= number_format($stock) ?></strong>
                                </td>

                                <td><?= (int)$v['hospital_count'] ?></td>

                                <td>
                                    <span class="ad-stock-badge <?= $stockClass ?>">
                                        <?= e($stockLabel) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="ad-empty">
                                No vaccine records found.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </div>
    </section>

    <!-- RECENT ACTIVITY + HOSPITAL PERFORMANCE -->
    <section class="ad-section">

        <div class="ad-section-heading">
            <div>
                <span class="ad-kicker">LATEST UPDATES</span>
                <h2>Recent Activity & Hospital Performance</h2>
            </div>
        </div>

        <div class="ad-bottom-grid">

            <!-- RECENT APPOINTMENTS -->
            <div class="ad-panel">

                <div class="ad-panel-heading">
                    <div>
                        <h3>Recent Appointments</h3>
                        <p>Latest patient bookings</p>
                    </div>

                    <a href="appointments.php" class="ad-small-link">
                        View All
                    </a>
                </div>

                <div class="ad-activity-list">

                    <?php if ($recent): ?>

                        <?php foreach ($recent as $r): ?>

                            <div class="ad-activity-item">

                                <span class="ad-activity-icon">
                                    <i class="fa-solid fa-calendar-check"></i>
                                </span>

                                <div class="ad-activity-info">
                                    <strong><?= e($r['patient']) ?></strong>

                                    <p>
                                        <?= e($r['vaccine']) ?>
                                        · <?= e($r['appt_date']) ?>
                                    </p>
                                </div>

                                <span class="ad-activity-status">
                                    <?= badge($r['status']) ?>
                                </span>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="ad-empty">
                            No appointments available yet.
                        </div>

                    <?php endif; ?>

                </div>

            </div>

            <!-- HOSPITAL PERFORMANCE -->
            <div class="ad-panel">

                <div class="ad-panel-heading">
                    <div>
                        <h3>Hospital Performance</h3>
                        <p>Top five hospitals by available stock</p>
                    </div>

                    <a href="hospitals.php" class="ad-small-link">
                        View All
                    </a>
                </div>

                <div class="ad-hospital-list">

                    <?php if ($hospitalPerformance): ?>

                        <?php foreach ($hospitalPerformance as $hospital): ?>

                            <div class="ad-hospital-item">

                                <span class="ad-hospital-icon">
                                    <i class="fa-solid fa-hospital"></i>
                                </span>

                                <div class="ad-hospital-info">
                                    <strong><?= e($hospital['name']) ?></strong>
                                    <small>
                                        <?= e($hospital['city']) ?>
                                        · <?= (int)$hospital['doctor_count'] ?> Doctors
                                        · <?= (int)$hospital['vaccine_count'] ?> Vaccines
                                    </small>
                                </div>

                                <span class="ad-hospital-stock">
                                    <?= number_format((int)$hospital['total_stock']) ?>
                                    <small>Doses</small>
                                </span>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="ad-empty">
                            No hospitals registered yet.
                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>
    </section>

    <!-- FOOTER NOTE -->
    <div class="ad-footer-note">
        <i class="fa-solid fa-shield-heart"></i>
        eVaccine · Smart Vaccination Management System
    </div>

</div>

<?php page_close('admin'); ?>
