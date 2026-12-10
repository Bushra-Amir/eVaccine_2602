<?php
require '../config.php';
require_role('patient');
$uid = (int)$_SESSION['uid'];

$q = $pdo->prepare('SELECT COUNT(*) FROM children WHERE user_id=?');
$q->execute([$uid]); $childrenCount = (int)$q->fetchColumn();

$q = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE user_id=? AND status='Completed'");
$q->execute([$uid]); $completedCount = (int)$q->fetchColumn();

$q = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE user_id=? AND status IN('Pending','Approved') AND appt_date>=CURDATE()");
$q->execute([$uid]); $upcomingCount = (int)$q->fetchColumn();

$q = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE user_id=? AND status='Pending'");
$q->execute([$uid]); $pendingCount = (int)$q->fetchColumn();

/* =====================================
   PATIENT VACCINATION REPORTS
===================================== */

$reportQuery = $pdo->prepare("
    SELECT
        a.id,
        a.appt_date,
        a.appt_time,
        a.status,
        c.full_name AS child_name,
        v.name AS vaccine,
        h.name AS hospital,
        d.name AS doctor
    FROM appointments a
    JOIN vaccines v ON v.id = a.vaccine_id
    JOIN hospitals h ON h.id = a.hospital_id
    LEFT JOIN children c ON c.id = a.child_id
    LEFT JOIN doctors d ON d.id = a.doctor_id
    WHERE a.user_id = ?
      AND a.status = 'Completed'
    ORDER BY a.appt_date DESC
    LIMIT 5
");

$reportQuery->execute([$uid]);
$reportRows = $reportQuery->fetchAll();

$s = $pdo->prepare("SELECT a.*, c.full_name child_name, v.name vaccine, h.name hospital
  FROM appointments a JOIN vaccines v ON v.id=a.vaccine_id
  LEFT JOIN children c ON c.id=a.child_id JOIN hospitals h ON h.id=a.hospital_id
  WHERE a.user_id=? AND a.status IN('Pending','Approved') AND a.appt_date>=CURDATE()
  ORDER BY a.appt_date ASC, a.appt_time ASC LIMIT 5");
$s->execute([$uid]); $rows = $s->fetchAll();

$cs = $pdo->prepare('SELECT id, full_name, dob, gender FROM children WHERE user_id=? ORDER BY id DESC LIMIT 3');
$cs->execute([$uid]); $childRows = $cs->fetchAll();

page_open('My Dashboard', 'patient', 'My Dashboard');
?>
<section class="patient-welcome">
  <div class="patient-welcome-copy">
    <span class="patient-eyebrow"><i class="fa-solid fa-heart-pulse"></i> FAMILY HEALTH PORTAL</span>
    <h1>Welcome back, <?= e($_SESSION['name']) ?>!</h1>
    <p>Keep your family's vaccination journey organised, one healthy step at a time.</p>
    <a class="btn patient-primary-btn" href="book.php"><i class="fa-regular fa-calendar-check"></i> Book a vaccination</a>
  </div>
  <div class="patient-welcome-art" aria-hidden="true"><i class="fa-solid fa-shield-heart"></i><span class="bubble bubble-one"><i class="bi bi-plus-lg"></i></span><span class="bubble bubble-two"><i class="bi bi-heart-fill"></i></span></div>
</section>

<div class="patient-stats row g-3">
  <article class="patient-stat stat-children col-12 col-sm-6 col-xl-3"><span class="patient-stat-icon"><i class="fa-solid fa-children"></i></span><div><small>Registered children</small><strong><?= $childrenCount ?></strong><a href="children.php">Manage children <i class="fa-solid fa-arrow-right"></i></a></div></article>
  <article class="patient-stat stat-upcoming col-12 col-sm-6 col-xl-3"><span class="patient-stat-icon"><i class="fa-regular fa-calendar-check"></i></span><div><small>Upcoming vaccinations</small><strong><?= $upcomingCount ?></strong><a href="appointments.php">View appointments <i class="fa-solid fa-arrow-right"></i></a></div></article>
  <article class="patient-stat stat-completed col-12 col-sm-6 col-xl-3"><span class="patient-stat-icon"><i class="fa-solid fa-syringe"></i></span><div><small>Vaccinations completed</small><strong><?= $completedCount ?></strong><a href="history.php">View history <i class="fa-solid fa-arrow-right"></i></a></div></article>
  <article class="patient-stat stat-pending col-12 col-sm-6 col-xl-3"><span class="patient-stat-icon"><i class="fa-regular fa-clock"></i></span><div><small>Waiting for approval</small><strong><?= $pendingCount ?></strong><a href="appointments.php">Check status <i class="fa-solid fa-arrow-right"></i></a></div></article>
</div>
<!-- PATIENT VIDEO SECTION -->
<section class="patient-video-section">

    <video class="patient-bg-video" autoplay muted loop playsinline>
        <source src="<?= BASE ?>/assets/istockphoto-1366150628-640_adpp_is.mp4" type="video/mp4">
    </video>

    <div class="patient-video-overlay"></div>

    <div class="patient-video-content">
        <span class="patient-video-label">
            FAMILY VACCINATION CARE
        </span>

        <h2>Protect Your Child's Future</h2>

        <p>
            Healthy children, brighter future.
            Stay updated with every important vaccination.
        </p>

        <a href="book.php" class="patient-video-btn">
            Book Vaccination
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>

</section>

<div class="patient-dashboard-grid row g-3">
  <section class="patient-card patient-main-card col-12 col-xl-7">
    <div class="patient-section-heading"><div><span class="patient-kicker">YOUR SCHEDULE</span><h2>Upcoming appointments</h2><p>Keep track of your next hospital visits.</p></div><a class="patient-text-link" href="appointments.php">View all <i class="fa-solid fa-arrow-right"></i></a></div>
    <?php if ($rows): ?>
      <div class="patient-appointment-list">
      <?php foreach ($rows as $r): ?>
        <article class="patient-appointment-row">
          <div class="patient-date-tile"><strong><?= e(date('d', strtotime($r['appt_date']))) ?></strong><span><?= e(date('M', strtotime($r['appt_date']))) ?></span></div>
          <div class="patient-appointment-info"><strong><?= e($r['vaccine']) ?></strong><span><i class="fa-solid fa-child"></i> <?= e($r['child_name'] ?: 'Child not specified') ?></span><span><i class="fa-solid fa-hospital"></i> <?= e($r['hospital']) ?></span></div>
          <div class="patient-appointment-meta"><?= badge($r['status']) ?><small><?= e(substr($r['appt_time'], 0, 5)) ?></small></div>
        </article>
      <?php endforeach; ?>
      </div>
      
    <?php else: ?>
      <div class="patient-empty"><span><i class="fa-regular fa-calendar-plus"></i></span><strong>No upcoming appointments</strong><p>When you book a vaccination, it will appear here.</p><a class="btn patient-primary-btn" href="book.php">Book appointment</a></div>
    <?php endif; ?>
  </section>

  <section class="patient-card col-12 col-xl-5">
    <div class="patient-section-heading"><div><span class="patient-kicker">FAMILY PROFILES</span><h2>My children</h2><p>Children linked to your account.</p></div><a class="patient-icon-link" href="children.php" aria-label="Manage children"><i class="fa-solid fa-arrow-up-right-from-square"></i></a></div>
    <?php if ($childRows): ?>
      <div class="patient-child-mini-list">
      <?php foreach ($childRows as $child): ?>
        <div class="patient-child-mini"><span class="patient-avatar"><i class="fa-solid fa-child-reaching"></i></span><div><strong><?= e($child['full_name']) ?></strong><small><?= e($child['gender'] ?: 'Child') ?> · <?= e(age($child['dob'])) ?></small></div><a href="book.php?child=<?= (int)$child['id'] ?>" aria-label="Book vaccination for <?= e($child['full_name']) ?>"><i class="fa-solid fa-arrow-right"></i></a></div>
      <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="patient-empty compact"><span><i class="fa-solid fa-children"></i></span><strong>Add your first child</strong><p>Create a child profile to book and track vaccinations.</p><a class="patient-text-link" href="children.php">Add child <i class="fa-solid fa-arrow-right"></i></a></div>
    <?php endif; ?>
  </section>
</div>

<!-- =====================================
     PATIENT VACCINATION REPORTS
===================================== -->

<section class="patient-card patient-reports-section">

    <div class="patient-section-heading">
        <div>
            <span class="patient-kicker">HEALTH RECORDS</span>
            <h2>My Vaccination Reports</h2>
            <p>View your family's completed vaccination records.</p>
        </div>

        <a href="history.php" class="patient-text-link">
            View All Reports
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>

    <?php if ($reportRows): ?>

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead>
                    <tr>
                        <th>Vaccine</th>
                        <th>Child</th>
                        <th>Hospital</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($reportRows as $report): ?>

                    <tr>
                        <td>
                            <strong>
                                <?= e($report['vaccine']) ?>
                            </strong>
                        </td>

                        <td>
                            <?= e($report['child_name'] ?: '—') ?>
                        </td>

                        <td>
                            <?= e($report['hospital']) ?>
                        </td>

                        <td>
                            <?= e($report['doctor'] ?: '—') ?>
                        </td>

                        <td>
                            <?= e(date(
                                'd M Y',
                                strtotime($report['appt_date'])
                            )) ?>
                        </td>

                        <td>
                            <?= badge($report['status']) ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <div class="patient-empty">
            <span>
                <i class="fa-solid fa-file-medical"></i>
            </span>

            <strong>No vaccination reports available</strong>

            <p>
                Your completed vaccination records will appear here.
            </p>

        </div>

    <?php endif; ?>

</section>


<section class="patient-tip"><span><i class="fa-solid fa-lightbulb"></i></span><div><strong>A helpful reminder</strong><p>Bring your child's vaccination card to every appointment and confirm the recommended schedule with the healthcare professional.</p></div></section>
<?php page_close('patient'); ?>
