<?php require '../config.php'; require_role('admin'); page_open('Reports', 'admin', 'Reports'); ?>
<div class="card">
    <h2>Vaccinations by vaccine <button class="btn sm" style="float:right" onclick="print()">Print</button></h2>
    <div class="table-responsive">
        <table class="table table-sm align-middle">
            <thead><tr><th>Vaccine</th><th>Booked</th><th>Completed</th><th>Stock left</th></tr></thead>
            <tbody>
                <?php foreach ($pdo->query("SELECT v.name, (SELECT COALESCE(SUM(stock),0) FROM hospital_vaccines WHERE vaccine_id=v.id) stock, COUNT(a.id) booked, SUM(a.status='Completed') done FROM vaccines v LEFT JOIN appointments a ON a.vaccine_id=v.id GROUP BY v.id ORDER BY v.name") as $r): ?>
                    <tr><td><?= e($r['name']) ?></td><td><?= (int)$r['booked'] ?></td><td><?= (int)$r['done'] ?></td><td><?= (int)$r['stock'] ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="card">
    <h2>Vaccinations by hospital</h2>
    <div class="table-responsive">
        <table class="table table-sm align-middle">
            <thead><tr><th>Hospital</th><th>Booked</th><th>Completed</th></tr></thead>
            <tbody>
                <?php foreach ($pdo->query("SELECT h.name, COUNT(a.id) booked, SUM(a.status='Completed') done FROM hospitals h LEFT JOIN appointments a ON a.hospital_id=h.id GROUP BY h.id ORDER BY h.name") as $r): ?>
                    <tr><td><?= e($r['name']) ?></td><td><?= (int)$r['booked'] ?></td><td><?= (int)$r['done'] ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php page_close('admin');
