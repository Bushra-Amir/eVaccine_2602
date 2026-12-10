<?php
require '../config.php';
require_role('patient');
$err = '';
$hos = $pdo->query('SELECT id,name,city,working_days,open_time,close_time FROM hospitals ORDER BY name')->fetchAll();
$hv = [];
foreach ($pdo->query('SELECT hv.hospital_id h, v.id, v.name, v.category, v.age_group FROM hospital_vaccines hv JOIN vaccines v ON v.id=hv.vaccine_id WHERE hv.stock>0 ORDER BY v.category DESC, v.id') as $r) {
  $hv[$r['h']][] = ['id'=>(int)$r['id'], 'n'=>$r['name'].' ('.$r['age_group'].')', 'c'=>$r['category']];
}
$dr = [];
foreach ($pdo->query('SELECT * FROM doctors ORDER BY name') as $r) {
  $dr[$r['hospital_id']][] = ['id'=>(int)$r['id'], 'n'=>$r['name'].' - '.$r['designation'], 's'=>substr($r['start_time'],0,5), 'e'=>substr($r['end_time'],0,5),
    'i'=>$r['job_title'].' | '.$r['qualification'].' | '.$r['university'].' | '.$r['experience_years'].' years experience | '.$r['available_days']];
}
$kidsQ = $pdo->prepare('SELECT id,full_name FROM children WHERE user_id=? ORDER BY full_name');
$kidsQ->execute([$_SESSION['uid']]); $kids = $kidsQ->fetchAll();

if (csrf_ok()) {
  $h = (int)($_POST['hospital'] ?? 0); $v = (int)($_POST['vaccine'] ?? 0);
  $dc = (int)($_POST['doctor'] ?? 0); $d = $_POST['date'] ?? ''; $t = $_POST['time'] ?? '';
  $c = (int)($_POST['child'] ?? 0);
  $okV = in_array($v, array_column($hv[$h] ?? [], 'id'), true);
  $doc = null; foreach ($dr[$h] ?? [] as $x) if ($x['id'] === $dc) $doc = $x;
  $own = $pdo->prepare('SELECT id FROM children WHERE id=? AND user_id=?');
  $own->execute([$c, $_SESSION['uid']]); $childExists = (bool)$own->fetch();
  $appointmentDate = DateTime::createFromFormat('!Y-m-d', $d);
  $dateErrors = DateTime::getLastErrors();
  $validDate = $appointmentDate &&
    ($dateErrors === false || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0)) &&
    $appointmentDate->format('Y-m-d') === $d &&
    $d >= date('Y-m-d');
  if (!$childExists || !$okV || !$doc || !preg_match('/^\d{2}:\d{2}$/', $t) || $t < $doc['s'] || $t >= $doc['e']
      || !$validDate) {
    $err = 'Please select your child, an available vaccine, a doctor, a valid future date and a time within the doctor’s duty hours.';
  } else {
    $dup = $pdo->prepare("SELECT id FROM appointments WHERE user_id=? AND vaccine_id=? AND appt_date=? AND child_id=? AND status IN('Pending','Approved')");
    $dup->execute([$_SESSION['uid'], $v, $d, $c]);
    if ($dup->fetch()) $err = 'You already booked this vaccine for this child on that date.';
    else {
      $pdo->prepare('INSERT INTO appointments(user_id,vaccine_id,hospital_id,doctor_id,child_id,appt_date,appt_time) VALUES(?,?,?,?,?,?,?)')
        ->execute([$_SESSION['uid'], $v, $h, $dc, $c, $d, $t.':00']);
      flash('Appointment booked. Waiting for admin approval.');
      header('Location: appointments.php'); exit;
    }
  }
}
$J = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_QUOT;
$selectedChild = (int)($_POST['child'] ?? $_GET['child'] ?? 0);
$selectedHospital = (int)($_POST['hospital'] ?? $_GET['hospital'] ?? 0);
page_open('Book Appointment', 'patient', 'Book Appointment');
?>
<div class="patient-page-heading"><div><span class="patient-kicker">VACCINATION BOOKING</span><h1>Book an appointment</h1><p>Choose your child, hospital and available vaccination slot.</p></div><span class="patient-heading-icon"><i class="fa-regular fa-calendar-check"></i></span></div>

<?php if ($err): ?><div class="patient-alert error"><i class="fa-solid fa-circle-exclamation"></i><?= e($err) ?></div><?php endif; ?>

<?php if (!$kids): ?>
  <section class="patient-card patient-empty"><span><i class="fa-solid fa-child-reaching"></i></span><strong>Add a child before booking</strong><p>This patient portal is for child vaccination. First create a child profile, then return here to book an appointment.</p><a class="btn patient-primary-btn" href="children.php"><i class="fa-solid fa-plus"></i> Add child details</a></section>
<?php else: ?>
<section class="patient-card patient-booking-card">
  <div class="patient-section-heading"><div><h2>Appointment details</h2><p>All fields are required to submit your booking.</p></div><span class="patient-step-label">STEP 1 · DETAILS</span></div>
  <form method="post" class="patient-form" id="bookingForm">
    <?= csrf() ?>
    <div class="patient-form-grid row g-3">
      <div class="col-12 col-md-6"><label for="child">Vaccination for <em>*</em></label><select class="form-select" name="child" id="child" required><option value="">Select child</option><?php foreach ($kids as $k): ?><option value="<?= (int)$k['id'] ?>" <?= $selectedChild === (int)$k['id'] ? 'selected' : '' ?>><?= e($k['full_name']) ?></option><?php endforeach; ?></select></div>
      <div class="col-12 col-md-6"><label for="h">Select hospital <em>*</em></label><select class="form-select" name="hospital" id="h" required><option value="">Select hospital</option><?php foreach ($hos as $x): ?><option value="<?= (int)$x['id'] ?>" <?= $selectedHospital === (int)$x['id'] ? 'selected' : '' ?>><?= e($x['name'].' - '.$x['city'].' ('.$x['working_days'].', '.substr($x['open_time'],0,5).'-'.substr($x['close_time'],0,5).')') ?></option><?php endforeach; ?></select></div>
      <div class="col-12 col-md-6"><label for="v">Available vaccine <em>*</em></label><select class="form-select" name="vaccine" id="v" required><option value="">Choose hospital first</option></select></div>
      <div class="col-12 col-md-6"><label for="d">Select doctor <em>*</em></label><select class="form-select" name="doctor" id="d" required><option value="">Choose hospital first</option></select></div>
      <div class="col-12 col-md-6"><label for="date">Appointment date <em>*</em></label><input class="form-control" type="date" name="date" id="date" min="<?= date('Y-m-d') ?>" value="<?= e($_POST['date'] ?? '') ?>" required></div>
      <div class="col-12 col-md-6"><label for="t">Available time <em>*</em></label><select class="form-select" name="time" id="t" required><option value="">Choose doctor first</option></select></div>
    </div>
    <div class="patient-doctor-info" id="di"><i class="fa-solid fa-circle-info"></i> Doctor details and available time slots will appear here.</div>
    <div class="patient-form-actions"><button class="btn patient-primary-btn" <?= !$hos ? 'disabled' : '' ?>><i class="fa-regular fa-calendar-check"></i> Confirm booking request</button></div>
  </form>
</section>
<?php endif; ?>

<script>
const HV = <?= json_encode($hv, $J) ?>;
const DR = <?= json_encode($dr, $J) ?>;
const selectedHospital = <?= (int)$selectedHospital ?>;
const $ = id => document.getElementById(id);
function onHospital() {
  const h = $('h'), v = $('v'), d = $('d');
  if (!h || !v || !d) return;
  v.innerHTML = ''; d.innerHTML = '';
  let group = '', optgroup;
  (HV[h.value] || []).forEach(x => {
    if (group !== x.c) { group = x.c; optgroup = document.createElement('optgroup'); optgroup.label = group; v.appendChild(optgroup); }
    optgroup.appendChild(new Option(x.n, x.id));
  });
  if (!v.options.length) v.add(new Option('No vaccine currently in stock', ''));
  (DR[h.value] || []).forEach(x => d.add(new Option(x.n, x.id)));
  if (!d.options.length) d.add(new Option('No doctor listed for this hospital', ''));
  onDoctor();
}
function onDoctor() {
  const h = $('h'), d = $('d'), t = $('t'), info = $('di');
  if (!h || !d || !t || !info) return;
  const x = (DR[h.value] || []).find(z => z.id == d.value);
  t.innerHTML = '';
  info.innerHTML = '';
  if (!x) { info.textContent = 'No doctor is currently listed for this hospital.'; t.add(new Option('No time slots available', '')); return; }
  const icon = document.createElement('i'); icon.className = 'fa-solid fa-user-doctor';
  info.appendChild(icon); info.appendChild(document.createTextNode(' ' + x.i));
  for (let m = (+x.s.slice(0,2))*60 + (+x.s.slice(3)); m < (+x.e.slice(0,2))*60 + (+x.e.slice(3)); m += 30) {
    const slot = String(Math.floor(m/60)).padStart(2,'0') + ':' + String(m%60).padStart(2,'0');
    t.add(new Option(slot, slot));
  }
  if (!t.options.length) t.add(new Option('No time slots available', ''));
}
if ($('h')) { $('h').addEventListener('change', onHospital); $('d').addEventListener('change', onDoctor); onHospital(); }
</script>
<?php page_close('patient'); ?>
