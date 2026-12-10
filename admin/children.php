<?php require '../config.php'; require_role('admin'); page_open('All Children', 'admin', 'All Children'); ?>
<div class="card">
    <h2>All Children</h2>
    <div class="table-responsive">
        <table class="table table-sm align-middle">
            <thead>
                <tr><th>Child</th><th>Gender</th><th>Age</th><th>Blood</th><th>Parent / Guardian</th><th>Phone</th><th>Vaccines done</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach ($pdo->query("SELECT c.*, u.name guardian, u.phone gphone, (SELECT COUNT(*) FROM appointments a WHERE a.child_id=c.id AND a.status='Completed') done FROM children c JOIN users u ON u.id=c.user_id ORDER BY c.full_name") as $c): ?>
                    <tr>
                        <td><?= e($c['full_name']) ?></td>
                        <td><?= e($c['gender']) ?></td>
                        <td><?= e(age($c['dob'])) ?></td>
                        <td><?= e($c['blood_group']) ?></td>
                        <td><?= e($c['guardian']) ?></td>
                        <td><?= e($c['gphone']) ?></td>
                        <td><?= (int)$c['done'] ?></td>
                        <td><a class="btn sm green" target="_blank" rel="noopener" href="<?= BASE ?>/report.php?child=<?= (int)$c['id'] ?>">Report</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php page_close('admin');
