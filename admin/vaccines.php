<?php require '../config.php'; require_role('admin');
if (csrf_ok()) {
  if (isset($_POST['del'])) { try { $pdo->prepare('DELETE FROM vaccines WHERE id=?')->execute([(int)$_POST['del']]); } catch (PDOException $ex) { flash('This vaccine has appointment records and cannot be deleted.'); header('Location: vaccines.php'); exit; } }
  elseif (trim($_POST['name'] ?? '') !== '' && !too_long(['name' => trim($_POST['name']), 'age_group' => trim($_POST['age_group'] ?? ''), 'description' => trim($_POST['description'] ?? '')])) $pdo->prepare('INSERT INTO vaccines(name,category,age_group,description) VALUES(?,?,?,?)')->execute([trim($_POST['name']), ($_POST['category'] ?? '') === 'Routine (EPI)' ? 'Routine (EPI)' : 'Optional / Private', trim($_POST['age_group']), trim($_POST['description'])]);
  flash('Vaccines updated. Set availability per hospital in Manage Hospitals.'); header('Location: vaccines.php'); exit;
}
page_open('Manage Vaccines', 'admin', 'Manage Vaccines'); ?>
<div class="card">
    <h2>Add Vaccine</h2>
    <form method="post">
        <?= csrf() ?>
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label" for="vaccine-name">Name</label>
                <input class="form-control" id="vaccine-name" name="name" maxlength="100" placeholder="Enter vaccine name" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="vaccine-category">Type</label>
                <select class="form-select" id="vaccine-category" name="category">
                    <option>Routine (EPI)</option>
                    <option>Optional / Private</option>
                </select>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="vaccine-age">Age group</label>
                <input class="form-control" id="vaccine-age" name="age_group" maxlength="60" placeholder="Enter recommended age group">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="vaccine-description">Description</label>
                <input class="form-control" id="vaccine-description" name="description" maxlength="255" placeholder="Enter vaccine description">
            </div>
        </div>
        <button class="btn mt-3">Add vaccine</button>
    </form>
</div>
<div class="card">
    <h2>Vaccines</h2>
    <div class="table-responsive">
        <table class="table table-sm align-middle">
            <thead>
                <tr><th>Name</th><th>Type</th><th>Age group</th><th>Hospitals having it</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach ($pdo->query('SELECT v.*, (SELECT COUNT(*) FROM hospital_vaccines WHERE vaccine_id=v.id AND stock>0) nh FROM vaccines v ORDER BY category DESC, id') as $v): ?>
                    <tr>
                        <td><?= e($v['name']) ?></td>
                        <td><?= e($v['category']) ?></td>
                        <td><?= e($v['age_group']) ?></td>
                        <td><?= (int)$v['nh'] ?></td>
                        <td>
                            <form method="post" class="inline" onsubmit="return confirm('Delete vaccine?')">
                                <?= csrf() ?>
                                <button class="btn sm red" name="del" value="<?= (int)$v['id'] ?>">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php page_close('admin');
