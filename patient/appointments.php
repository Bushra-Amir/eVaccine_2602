<?php
require '../config.php';
require_role('patient');
if (csrf_ok() && isset($_POST['cancel'])) {
  $pdo->prepare("UPDATE appointments SET status='Cancelled' WHERE id=? AND user_id=? AND status IN('Pending','Approved')")
      ->execute([(int)$_POST['cancel'], $_SESSION['uid']]);
  flash('Appointment cancelled.'); header('Location: appointments.php'); exit;
}
$s = $pdo->prepare('SELECT a.*, c.full_name child_name, v.name vaccine, h.name hospital, d.name doctor
  FROM appointments a JOIN vaccines v ON v.id=a.vaccine_id LEFT JOIN children c ON c.id=a.child_id
  JOIN hospitals h ON h.id=a.hospital_id LEFT JOIN doctors d ON d.id=a.doctor_id
  WHERE a.user_id=? ORDER BY a.appt_date DESC, a.appt_time DESC');
$s->execute([$_SESSION['uid']]); $rows = $s->fetchAll();
page_open('My Appointments', 'patient', 'My Appointments');
?>
<div class="patient-page-heading"><div><span class="patient-kicker">YOUR BOOKINGS</span><h1>My Appointments</h1><p>Review your child's vaccination bookings and their current status.</p></div><a class="btn patient-primary-btn" href="book.php"><i class="fa-solid fa-plus"></i> New appointment</a></div>
<section class="patient-card">
  <div class="patient-section-heading"><div><h2>Appointment records <span class="patient-count"><?= count($rows) ?></span></h2><p>Pending and approved appointments can be cancelled.</p></div></div>
  <?php if ($rows): ?>
  <div class="patient-table-wrap table-responsive"><table class="patient-table table align-middle mb-0"><thead><tr><th>Child</th><th>Vaccine</th><th>Hospital & doctor</th><th>Date & time</th><th>Status</th><th>Action</th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?><tr>
    <td><strong><?= e($r['child_name'] ?: 'Child not specified') ?></strong></td>
    <td><?= e($r['vaccine']) ?></td>
    <td><?= e($r['hospital']) ?><small class="patient-cell-sub"><?= e($r['doctor'] ?: 'Doctor not assigned') ?></small></td>
    <td><?= e(date('d M Y', strtotime($r['appt_date']))) ?><small class="patient-cell-sub"><?= e(substr($r['appt_time'],0,5)) ?></small></td>
    <td><?= badge($r['status']) ?></td>
    <td><?php if (in_array($r['status'], ['Pending','Approved'], true)): ?><form method="post" class="inline" onsubmit="return confirm('Are you sure you want to cancel this appointment?')"><?= csrf() ?><button class="patient-cancel-btn" name="cancel" value="<?= (int)$r['id'] ?>"><i class="fa-solid fa-xmark"></i> Cancel</button></form><?php else: ?><span class="patient-muted">—</span><?php endif; ?></td>
  </tr><?php endforeach; ?>
  </tbody></table></div>
  <?php else: ?><div class="patient-empty"><span><i class="fa-regular fa-calendar"></i></span><strong>No appointments yet</strong><p>Your vaccination bookings will appear here.</p><a class="btn patient-primary-btn" href="book.php">Book an appointment</a></div><?php endif; ?>
</section>
<?php page_close('patient'); ?>
