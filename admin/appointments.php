<?php require '../config.php'; require_role('admin');
if (csrf_ok()) {   // approve / reject / complete / missed
  $id = (int)($_POST['id'] ?? 0); $s = $_POST['status'] ?? '';
  if (!in_array($s, ['Approved', 'Rejected', 'Completed', 'Missed'], true)) flash('Invalid action.');
  else {
    if ($s === 'Approved' || $s === 'Rejected') $u = $pdo->prepare("UPDATE appointments SET status=? WHERE id=? AND status='Pending'");
    else $u = $pdo->prepare("UPDATE appointments SET status=? WHERE id=? AND status='Approved' AND appt_date<=CURDATE()");
    $u->execute([$s, $id]);
    if (!$u->rowCount()) flash('Could not update. Completed/Missed can only be set for approved appointments on or after their date.');
    else {
      if ($s === 'Completed') $pdo->prepare('UPDATE hospital_vaccines hv JOIN appointments a ON a.vaccine_id=hv.vaccine_id AND a.hospital_id=hv.hospital_id SET hv.stock=GREATEST(hv.stock-1,0) WHERE a.id=?')->execute([$id]);
      flash('Appointment marked ' . strtolower($s) . '.');
    }
  }
  header('Location: appointments.php'); exit;
}
page_open('Appointments', 'admin', 'Appointments'); ?>
<div class="card"><h2>Appointments</h2><div class="table-responsive"><table class="table table-sm align-middle"><thead><tr><th>#</th><th>Patient</th><th>For</th><th>Vaccine</th><th>Hospital</th><th>Doctor</th><th>Date &amp; Time</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php foreach ($pdo->query('SELECT a.*, c.full_name child_name, u.name patient, v.name vaccine, h.name hospital, d.name doctor FROM appointments a JOIN users u ON u.id=a.user_id JOIN vaccines v ON v.id=a.vaccine_id LEFT JOIN children c ON c.id=a.child_id JOIN hospitals h ON h.id=a.hospital_id LEFT JOIN doctors d ON d.id=a.doctor_id ORDER BY a.id DESC') as $r): ?>
<tr><td><?= $r['id'] ?></td><td><?= e($r['patient']) ?></td><td><?= e($r['child_name'] ?: 'Self') ?></td><td><?= e($r['vaccine']) ?></td><td><?= e($r['hospital']) ?></td><td><?= e($r['doctor'] ?: '-') ?></td>
<td><?= e($r['appt_date']) ?>, <?= e(substr($r['appt_time'], 0, 5)) ?></td><td><?= badge($r['status']) ?></td><td>
<?php $btn = fn($s, $cls) => '<form method="post" class="inline">' . csrf() . '<input type="hidden" name="id" value="' . $r['id'] . '"><button class="btn sm ' . $cls . '" name="status" value="' . $s . '">' . $s . '</button></form> ';
if ($r['status'] === 'Pending') echo $btn('Approved', 'green') . $btn('Rejected', 'red');
if ($r['status'] === 'Approved' && $r['appt_date'] <= date('Y-m-d')) echo $btn('Completed', 'green') . $btn('Missed', 'red'); ?></td></tr><?php endforeach; ?></tbody></table></div></div><?php page_close('admin');
