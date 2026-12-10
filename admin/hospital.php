<?php require '../config.php'; require_role('admin');
$hid = (int)($_GET['id'] ?? 0); $h = $pdo->prepare('SELECT * FROM hospitals WHERE id=?'); $h->execute([$hid]); $h = $h->fetch();
if (!$h) { header('Location: hospitals.php'); exit; }
$dc = ['name','designation','job_title','specialization','qualification','university','training','experience_years','license_no','phone','email','available_days','start_time','end_time'];
if (csrf_ok()) {
  $a = $_POST['action'] ?? '';
  if ($a === 'vaccines') {   // which vaccines this hospital has, and how many doses
    foreach ($pdo->query('SELECT id FROM vaccines')->fetchAll(PDO::FETCH_COLUMN) as $vid) {
      if (isset($_POST['avail'][$vid])) $pdo->prepare('INSERT INTO hospital_vaccines(hospital_id,vaccine_id,stock) VALUES(?,?,?) ON DUPLICATE KEY UPDATE stock=VALUES(stock)')->execute([$hid, $vid, min(100000, max(0, (int)($_POST['stock'][$vid] ?? 0)))]);
      else $pdo->prepare('DELETE FROM hospital_vaccines WHERE hospital_id=? AND vaccine_id=?')->execute([$hid, $vid]);
    }
    flash('Vaccine availability saved.');
  } elseif ($a === 'doc_del') { $pdo->prepare('DELETE FROM doctors WHERE id=? AND hospital_id=?')->execute([(int)$_POST['id'], $hid]); flash('Doctor deleted.'); }
  elseif ($a === 'doc_save') {
    $v = array_map(fn($c) => ($x = trim($_POST[$c] ?? '')) === '' ? null : $x, $dc);
    $dd = array_combine($dc, $v);
    if (!$v[0] || !$v[12] || !$v[13] || $v[12] >= $v[13]) flash('Doctor name and valid start/end time are required.');
    elseif ($dd['email'] !== null && !filter_var($dd['email'], FILTER_VALIDATE_EMAIL)) flash('Enter a valid doctor email.');
    elseif ($dd['phone'] !== null && !valid_phone($dd['phone'])) flash('Enter a valid doctor phone number.');
    elseif ($dd['experience_years'] !== null && (!ctype_digit($dd['experience_years']) || $dd['experience_years'] > 60)) flash('Experience must be a whole number from 0 to 60.');
    elseif ($dd['available_days'] !== null && !valid_days($dd['available_days'])) flash('Available days must look like Mon-Sat or Mon-Fri, Sun.');
    elseif ($m = too_long($dd)) flash($m);
    else {
      if (!empty($_POST['id'])) $pdo->prepare('UPDATE doctors SET ' . implode('=?,', $dc) . '=? WHERE id=? AND hospital_id=?')->execute([...$v, (int)$_POST['id'], $hid]);
      else $pdo->prepare('INSERT INTO doctors(hospital_id,' . implode(',', $dc) . ') VALUES(?,' . implode(',', array_fill(0, count($dc), '?')) . ')')->execute([$hid, ...$v]);
      flash('Doctor saved.');
    }
  }
  header('Location: hospital.php?id=' . $hid); exit;
}
$have = $pdo->prepare('SELECT vaccine_id, stock FROM hospital_vaccines WHERE hospital_id=?'); $have->execute([$hid]); $have = $have->fetchAll(PDO::FETCH_KEY_PAIR);
$ed = null; if (isset($_GET['doc'])) { $q = $pdo->prepare('SELECT * FROM doctors WHERE id=? AND hospital_id=?'); $q->execute([(int)$_GET['doc'], $hid]); $ed = $q->fetch(); if ($ed) { $ed['start_time'] = substr($ed['start_time'], 0, 5); $ed['end_time'] = substr($ed['end_time'], 0, 5); } }
$d = $ed ?: ['available_days' => 'Mon-Sat', 'start_time' => '09:00', 'end_time' => '14:00'];
page_open($h['name'], 'admin', 'Manage Hospitals'); ?>

<h2><i class="bi bi-hospital me-2" aria-hidden="true"></i><?= e($h['name']) ?> <small style="font-size:14px"><?= e($h['working_days']) ?>, <?= substr($h['open_time'], 0, 5) ?>-<?= substr($h['close_time'], 0, 5) ?></small></h2>
<div class="card"><h2>Vaccines available at this hospital</h2><form method="post"><?= csrf() ?><input type="hidden" name="action" value="vaccines">
<div class="table-responsive"><table class="table table-sm align-middle"><thead><tr><th>Available</th><th>Vaccine</th><th>Type</th><th>Age</th><th>Doses in stock</th></tr></thead><tbody>
<?php foreach ($pdo->query('SELECT * FROM vaccines ORDER BY category DESC, id') as $v): $on = isset($have[$v['id']]); ?>
<tr><td><input type="checkbox" style="width:auto" name="avail[<?= $v['id'] ?>]" value="1" <?= $on ? 'checked' : '' ?>></td><td><?= e($v['name']) ?></td><td><?= e($v['category']) ?></td><td><?= e($v['age_group']) ?></td>
<td><input type="number" min="0" name="stock[<?= $v['id'] ?>]" value="<?= $have[$v['id']] ?? 0 ?>" style="width:90px;padding:5px"></td></tr><?php endforeach; ?></tbody></table></div><button class="btn">Save availability</button></form></div>
<div class="card"><h2><?= $ed ? 'Edit' : 'Add' ?> Doctor</h2><form method="post"><?= csrf() ?><input type="hidden" name="action" value="doc_save"><input type="hidden" name="id" value="<?= e($ed['id'] ?? '') ?>"><div class="row g-3">
<?= fld('name', 'Doctor name *', $d, 'text', null, true) ?><?= fld('designation', 'Position / designation', $d) ?><?= fld('job_title', 'Job (role at hospital)', $d) ?><?= fld('specialization', 'Specialization', $d) ?>
<?= fld('qualification', 'Education / degrees (MBBS, FCPS...)', $d) ?><?= fld('university', 'Studied at (university / college)', $d) ?><?= fld('training', 'Training / other education', $d) ?><?= fld('experience_years', 'Experience (years)', $d, 'int') ?>
<?= fld('license_no', 'PMDC licence no.', $d) ?><?= fld('phone', 'Phone', $d) ?><?= fld('email', 'Email', $d) ?><?= fld('available_days', 'Available days', $d) ?>
<?= fld('start_time', 'Duty start', $d, 'time', null, true) ?><?= fld('end_time', 'Duty end', $d, 'time', null, true) ?></div><br><button class="btn">Save doctor</button> <?php if ($ed) echo '<a class="btn out" href="hospital.php?id=' . $hid . '">Cancel</a>'; ?></form></div>
<div class="card"><h2>Doctors</h2><div class="table-responsive"><table class="table table-sm align-middle"><thead><tr><th>Name</th><th>Position</th><th>Education</th><th>Studied at</th><th>Hours</th><th></th></tr></thead><tbody>
<?php foreach ($pdo->query('SELECT * FROM doctors WHERE hospital_id=' . $hid . ' ORDER BY name') as $x): ?><tr><td><?= e($x['name']) ?></td><td><?= e($x['designation']) ?></td><td><?= e($x['qualification']) ?></td><td><?= e($x['university']) ?></td>
<td><?= e($x['available_days']) ?>, <?= substr($x['start_time'], 0, 5) ?>-<?= substr($x['end_time'], 0, 5) ?></td><td><a class="btn sm" href="?id=<?= $hid ?>&doc=<?= $x['id'] ?>">Edit</a>
<form method="post" class="inline" onsubmit="return confirm('Delete doctor?')"><?= csrf() ?><input type="hidden" name="action" value="doc_del"><button class="btn sm red" name="id" value="<?= $x['id'] ?>">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div></div>
<p><a href="hospitals.php">← Back to hospitals</a></p><?php page_close('admin');
