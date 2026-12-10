<?php require '../config.php'; require_role('admin');
if (csrf_ok() && isset($_POST['del'])) { $pdo->prepare("DELETE FROM users WHERE id=? AND role='patient'")->execute([(int)$_POST['del']]); flash('Patient deleted.'); header('Location: patients.php'); exit; }
page_open('Manage Patients', 'admin', 'Manage Patients'); ?>
<div class="card"><h2>Manage Patients</h2><table><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th><th></th></tr>
<?php foreach ($pdo->query("SELECT * FROM users WHERE role='patient' ORDER BY id DESC") as $i => $u): ?>
<tr><td><?= $i + 1 ?></td><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['phone']) ?></td><td><?= e(substr($u['created_at'], 0, 10)) ?></td>
<td><form method="post" class="inline" onsubmit="return confirm('Delete this patient and their appointments?')"><?= csrf() ?><button class="btn sm red" name="del" value="<?= $u['id'] ?>">Delete</button></form></td></tr><?php endforeach; ?></table></div><?php page_close('admin');
