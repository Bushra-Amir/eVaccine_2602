<?php // Site search: hospitals, vaccines and doctors.
require 'config.php';
$q = trim($_GET['q'] ?? ''); $like = '%' . addcslashes($q, '%_\\') . '%';
page_open('Search', '', ''); ?>
<h2>Search results for "<?= e($q) ?>"</h2>
<?php if (mb_strlen($q) < 2) { echo '<div class="card">Type at least 2 letters, for example "polio", "Dr. Ayesha" or "Clifton".</div>'; page_close(); exit; }
$h = $pdo->prepare('SELECT * FROM hospitals WHERE name LIKE ? OR city LIKE ? OR address LIKE ? ORDER BY name'); $h->execute([$like, $like, $like]); $h = $h->fetchAll();
$v = $pdo->prepare('SELECT v.*, GROUP_CONCAT(hs.name ORDER BY hs.name SEPARATOR ", ") hospitals FROM vaccines v LEFT JOIN hospital_vaccines hv ON hv.vaccine_id=v.id AND hv.stock>0 LEFT JOIN hospitals hs ON hs.id=hv.hospital_id
  WHERE v.name LIKE ? OR v.description LIKE ? OR v.age_group LIKE ? OR v.category LIKE ? GROUP BY v.id ORDER BY v.category DESC, v.id'); $v->execute([$like, $like, $like, $like]); $v = $v->fetchAll();
$d = $pdo->prepare('SELECT d.*, hs.name hospital FROM doctors d JOIN hospitals hs ON hs.id=d.hospital_id WHERE d.name LIKE ? OR d.designation LIKE ? OR d.job_title LIKE ? OR d.specialization LIKE ? OR d.qualification LIKE ? OR d.university LIKE ? ORDER BY d.name');
$d->execute([$like, $like, $like, $like, $like, $like]); $d = $d->fetchAll();
if (!$h && !$v && !$d) echo '<div class="card">No hospital, vaccine or doctor found. Try another word.</div>'; ?>
<?php if ($h): ?><div class="card"><h2>Hospitals (<?= count($h) ?>)</h2><table><tr><th>Name</th><th>City</th><th>Address</th><th>Timings</th><th></th></tr>
<?php foreach ($h as $x) echo '<tr><td>' . e($x['name']) . '</td><td>' . e($x['city']) . '</td><td>' . e($x['address']) . '</td><td>' . e($x['working_days']) . ' ' . substr($x['open_time'], 0, 5) . '-' . substr($x['close_time'], 0, 5) . '</td><td><a class="btn sm" href="' . BASE . '/hospital_view.php?id=' . $x['id'] . '">Details</a></td></tr>'; ?></table></div><?php endif; ?>
<?php if ($v): ?><div class="card"><h2>Vaccines (<?= count($v) ?>)</h2><table><tr><th>Vaccine</th><th>Type</th><th>Age</th><th>Available at</th></tr>
<?php foreach ($v as $x) echo '<tr><td>' . e($x['name']) . '<br><small>' . e($x['description']) . '</small></td><td>' . e($x['category']) . '</td><td>' . e($x['age_group']) . '</td><td>' . ($x['hospitals'] ? e($x['hospitals']) : 'Not available') . '</td></tr>'; ?></table></div><?php endif; ?>
<?php if ($d): ?><div class="card"><h2>Doctors (<?= count($d) ?>)</h2><table><tr><th>Doctor</th><th>Position</th><th>Education</th><th>Studied at</th><th>Hospital</th></tr>
<?php foreach ($d as $x) echo '<tr><td>' . e($x['name']) . '</td><td>' . e($x['designation']) . '<br><small>' . e($x['job_title']) . '</small></td><td>' . e($x['qualification']) . '</td><td>' . e($x['university']) . '</td><td><a href="' . BASE . '/hospital_view.php?id=' . $x['hospital_id'] . '">' . e($x['hospital']) . '</a></td></tr>'; ?></table></div><?php endif; ?>
<?php page_close();
