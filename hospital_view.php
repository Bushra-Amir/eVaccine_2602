
<?php
require 'config.php';

$q = $pdo->prepare('SELECT * FROM hospitals WHERE id=?');
$q->execute([(int)($_GET['id'] ?? 0)]);
$h = $q->fetch();

if (!$h) {
    header('Location: hospitals.php');
    exit;
}

$docs = $pdo->prepare(
    'SELECT * FROM doctors WHERE hospital_id=? ORDER BY name'
);
$docs->execute([$h['id']]);

$vac = $pdo->prepare(
    'SELECT v.name, v.category, v.age_group, hv.stock
     FROM hospital_vaccines hv
     JOIN vaccines v ON v.id=hv.vaccine_id
     WHERE hv.hospital_id=?
     ORDER BY v.category DESC, v.id'
);
$vac->execute([$h['id']]);

page_open($h['name'], '', 'Hospitals');
?>

<div class="ev-hospital-view">

    <!-- HOSPITAL PROFILE -->
    <section class="ev-hospital-hero">
        <div class="ev-hospital-icon">
            <i class="fa-solid fa-hospital"></i>
        </div>

        <div class="ev-hospital-info">
            <span class="ev-section-label">VERIFIED HEALTHCARE FACILITY</span>

            <h1><?= e($h['name']) ?></h1>

            <p class="ev-hospital-address">
                <i class="fa-solid fa-location-dot"></i>
                <?= e($h['address']) ?>, <?= e($h['city']) ?>
            </p>

            <div class="ev-hospital-details">
                <span>
                    <i class="fa-solid fa-phone"></i>
                    <?= e($h['phone']) ?>
                </span>

                <span>
                    <i class="fa-solid fa-clock"></i>
                    <?= e($h['working_days']) ?>,
                    <?= substr($h['open_time'], 0, 5) ?>
                    -
                    <?= substr($h['close_time'], 0, 5) ?>
                </span>
            </div>

            <a class="ev-book-btn"
               href="<?= BASE ?>/patient/book.php?hospital=<?= (int)$h['id'] ?>">
                <i class="fa-solid fa-calendar-check"></i>
                Book Appointment
            </a>
        </div>

        <div class="ev-hero-decoration">
            <i class="fa-solid fa-shield-heart"></i>
        </div>
    </section>


    <!-- DOCTORS SECTION -->
    <section class="ev-hospital-section">

        <div class="ev-section-heading">
            <div>
                <span class="ev-section-label">OUR MEDICAL TEAM</span>
                <h2>Doctors Who Give Vaccines</h2>
                <p>Meet the healthcare professionals at this hospital.</p>
            </div>

            <div class="ev-heading-icon">
                <i class="fa-solid fa-user-doctor"></i>
            </div>
        </div>

        <div class="ev-doctor-grid">

            <?php
            $doctorCount = 0;
            foreach ($docs as $d):
                $doctorCount++;
            ?>

                <article class="ev-doctor-card">

                    <div class="ev-doctor-top">
                        <div class="ev-doctor-avatar">
                            <i class="fa-solid fa-user-doctor"></i>
                        </div>

                        <div>
                            <h3><?= e($d['name']) ?></h3>
                            <span class="ev-doctor-position">
                                <?= e($d['designation']) ?>
                            </span>
                        </div>
                    </div>

                    <p class="ev-doctor-job">
                        <?= e($d['job_title']) ?>
                    </p>

                    <div class="ev-doctor-details">

                        <div>
                            <i class="fa-solid fa-stethoscope"></i>
                            <span><b>Specialty</b><?= e($d['specialization']) ?></span>
                        </div>

                        <div>
                            <i class="fa-solid fa-graduation-cap"></i>
                            <span><b>Qualification</b><?= e($d['qualification']) ?></span>
                        </div>

                        <div>
                            <i class="fa-solid fa-building-columns"></i>
                            <span><b>University</b><?= e($d['university']) ?></span>
                        </div>

                        <div>
                            <i class="fa-solid fa-award"></i>
                            <span><b>Training</b><?= e($d['training']) ?></span>
                        </div>

                        <div>
                            <i class="fa-solid fa-briefcase"></i>
                            <span><b>Experience</b><?= e($d['experience_years']) ?> years</span>
                        </div>

                        <div>
                            <i class="fa-solid fa-id-card"></i>
                            <span><b>Licence</b><?= e($d['license_no']) ?></span>
                        </div>

                        <div>
                            <i class="fa-solid fa-calendar-days"></i>
                            <span>
                                <b>Duty Schedule</b>
                                <?= e($d['available_days']) ?>,
                                <?= substr($d['start_time'], 0, 5) ?> -
                                <?= substr($d['end_time'], 0, 5) ?>
                            </span>
                        </div>

                        <div>
                            <i class="fa-solid fa-phone"></i>
                            <span><b>Contact</b><?= e($d['phone']) ?></span>
                        </div>

                    </div>
                </article>

            <?php endforeach; ?>

            <?php if ($doctorCount === 0): ?>
                <div class="ev-empty-state">
                    <i class="fa-solid fa-user-doctor"></i>
                    <h3>No Doctors Listed Yet</h3>
                    <p>Doctor information will appear here when available.</p>
                </div>
            <?php endif; ?>

        </div>
    </section>


    <!-- VACCINES SECTION -->
    <section class="ev-hospital-section">

        <div class="ev-section-heading">
            <div>
                <span class="ev-section-label">VACCINATION SERVICES</span>
                <h2>Vaccines Available</h2>
                <p>Check the vaccines currently listed at this hospital.</p>
            </div>

            <div class="ev-heading-icon">
                <i class="fa-solid fa-syringe"></i>
            </div>
        </div>

        <div class="ev-vaccine-table-wrap">
            <table class="ev-vaccine-table">
                <thead>
                    <tr>
                        <th>Vaccine</th>
                        <th>Type</th>
                        <th>Age Group</th>
                        <th>Availability</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $vaccineCount = 0;
                    foreach ($vac as $v):
                        $vaccineCount++;
                    ?>

                        <tr>
                            <td>
                                <strong>
                                    <i class="fa-solid fa-shield-virus"></i>
                                    <?= e($v['name']) ?>
                                </strong>
                            </td>

                            <td><?= e($v['category']) ?></td>

                            <td><?= e($v['age_group']) ?></td>

                            <td>
                                <?php if ((int)$v['stock'] > 0): ?>
                                    <span class="ev-stock-status available">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Available
                                    </span>
                                <?php else: ?>
                                    <span class="ev-stock-status unavailable">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                        Out of Stock
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                    <?php if ($vaccineCount === 0): ?>
                        <tr>
                            <td colspan="4" class="ev-no-vaccine">
                                No vaccine information is available yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>

    <a href="<?= BASE ?>/hospitals.php" class="ev-back-link">
        <i class="fa-solid fa-arrow-left"></i>
        Back to Hospitals
    </a>

</div>

<?php page_close(); ?>
