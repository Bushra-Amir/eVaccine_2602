<?php
require '../config.php';
require_role('patient');
$s = $pdo->prepare("SELECT a.*, c.full_name child_name, v.name vaccine, h.name hospital, d.name doctor
  FROM appointments a JOIN vaccines v ON v.id=a.vaccine_id LEFT JOIN children c ON c.id=a.child_id
  JOIN hospitals h ON h.id=a.hospital_id LEFT JOIN doctors d ON d.id=a.doctor_id
  WHERE a.user_id=? AND a.status='Completed' ORDER BY a.appt_date DESC");
$s->execute([$_SESSION['uid']]); $rows = $s->fetchAll();
page_open('Vaccination History', 'patient', 'Vaccination History');
?>
<div class="patient-page-heading"><div><span class="patient-kicker">HEALTH RECORDS</span><h1>Vaccination History</h1><p>A record of vaccinations marked as completed by the hospital.</p></div><span class="patient-heading-icon"><i class="fa-solid fa-shield-heart"></i></span></div>
<section class="patient-card">
  <div class="patient-section-heading"><div><h2>Completed vaccinations <span class="patient-count"><?= count($rows) ?></span></h2><p>Keep this record for your child's future healthcare visits.</p></div></div>
  <?php if ($rows): ?>
  <div class="patient-history-list">
    <?php foreach ($rows as $r): ?>
      <article class="patient-history-row"><span class="patient-history-icon"><i class="fa-solid fa-syringe"></i></span><div class="patient-history-main"><strong><?= e($r['vaccine']) ?></strong><span><?= e($r['child_name'] ?: 'Child not specified') ?> · <?= e($r['hospital']) ?></span><?php if (!empty($r['doctor'])): ?><small>Doctor: <?= e($r['doctor']) ?></small><?php endif; ?></div><div class="patient-history-date"><strong><?= e(date('d M Y', strtotime($r['appt_date']))) ?></strong><span><i class="fa-solid fa-circle-check"></i> Completed</span></div></article>
    <?php endforeach; ?>
  </div>
  <?php else: ?><div class="patient-empty"><span><i class="fa-solid fa-syringe"></i></span><strong>No completed vaccinations yet</strong><p>Once the hospital marks a vaccination as completed, it will be listed here.</p><a class="patient-text-link" href="book.php">Book a vaccination <i class="fa-solid fa-arrow-right"></i></a></div><?php endif; ?>
</section>
<?php page_close('patient'); ?>
