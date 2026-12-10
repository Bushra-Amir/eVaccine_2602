
<?php
require '../config.php';
require_role('patient');

$uid = (int)($_SESSION['uid'] ?? 0);
$err = '';

$cols = [
    'full_name',
    'gender',
    'dob',
    'birth_place',
    'birth_cert_no',
    'blood_group',
    'birth_weight',
    'delivery_type',
    'allergies',
    'medical_conditions',
    'notes'
];

/* Save / Delete child */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {

    // DELETE CHILD
    if (isset($_POST['del'])) {
        try {
            $del = $pdo->prepare(
                'DELETE FROM children WHERE id=? AND user_id=?'
            );
            $del->execute([(int)$_POST['del'], $uid]);

            flash(
                $del->rowCount()
                    ? 'Child record deleted successfully.'
                    : 'Child record was not found.'
            );

        } catch (PDOException $e) {
            flash('This child cannot be deleted because related records exist.');
        }

        header('Location: children.php');
        exit;
    }

    // GET FORM DATA
    $v = [];

    foreach ($cols as $c) {
        $value = trim($_POST[$c] ?? '');
        $v[] = ($value === '') ? null : $value;
    }

    $data = array_combine($cols, $v);

    // VALIDATION
    if (empty($data['full_name'])) {
        $err = 'Child name is required.';

    } elseif (empty($data['dob'])) {
        $err = 'Date of birth is required.';

    } else {
        $dob = DateTime::createFromFormat('!Y-m-d', $data['dob']);
        $dobErrors = DateTime::getLastErrors();

        if (
            !$dob ||
            ($dobErrors !== false && ($dobErrors['warning_count'] > 0 || $dobErrors['error_count'] > 0)) ||
            $dob->format('Y-m-d') !== $data['dob']
        ) {
            $err = 'Please enter a valid date of birth.';

        } elseif ($data['dob'] > date('Y-m-d')) {
            $err = 'Date of birth cannot be in the future.';

        } elseif (
            $data['birth_weight'] !== null &&
            (!is_numeric($data['birth_weight']) || (float)$data['birth_weight'] < 0)
        ) {
            $err = 'Please enter a valid birth weight.';

        } elseif ($m = too_long($data)) {
            $err = $m;
        }
    }

    // SAVE DATA
    if ($err === '') {
        try {
            if (!empty($_POST['id'])) {

                $childId = (int)$_POST['id'];

                // Confirm child belongs to logged-in patient
                $check = $pdo->prepare(
                    'SELECT id FROM children WHERE id=? AND user_id=?'
                );
                $check->execute([$childId, $uid]);

                if (!$check->fetch()) {
                    flash('Child record not found.');
                    header('Location: children.php');
                    exit;
                }

                $set = implode('=?,', $cols) . '=?';

                $sql = "UPDATE children SET $set WHERE id=? AND user_id=?";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([...$v, $childId, $uid]);

                flash('Child details updated successfully.');

            } else {

                $columns = implode(',', $cols);
                $placeholders = implode(',', array_fill(0, count($cols), '?'));

                $sql = "INSERT INTO children (user_id, $columns)
                        VALUES (?, $placeholders)";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([$uid, ...$v]);

                flash('Child details saved successfully.');
            }

            header('Location: children.php');
            exit;

        } catch (PDOException $e) {
            $err = 'Unable to save child details. Please check the entered information.';
        }
    }
}

/* LOAD CHILD FOR EDIT */
$edit = null;

if (isset($_GET['edit'])) {
    $q = $pdo->prepare(
        'SELECT * FROM children WHERE id=? AND user_id=?'
    );

    $q->execute([(int)$_GET['edit'], $uid]);
    $edit = $q->fetch();

    if (!$edit) {
        flash('Child record not found.');
        header('Location: children.php');
        exit;
    }
}

/* FORM DATA */
$d = $edit ?: [];

if ($err !== '' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = array_merge($d, $_POST);
}

/* LOAD CHILDREN */
$list = $pdo->prepare("
    SELECT
        c.*,
        (
            SELECT COUNT(*)
            FROM appointments a
            WHERE a.child_id = c.id
            AND a.status = 'Completed'
        ) AS done
    FROM children c
    WHERE c.user_id = ?
    ORDER BY c.full_name
");

$list->execute([$uid]);
$children = $list->fetchAll();

/* PAGE */
page_open('My Children', 'patient', 'My Children');
?>

<div class="patient-page-heading">
    <div>
        <span class="patient-kicker">FAMILY PROFILES</span>
        <h1>My Children</h1>
        <p>Add your children's details and manage their vaccination records.</p>
    </div>

    <span class="patient-heading-icon">
        <i class="fa-solid fa-children"></i>
    </span>
</div>


<!-- ADD / EDIT FORM -->
<section class="patient-card patient-form-card">

    <div class="patient-section-heading">
        <div>
            <h2><?= $edit ? 'Update child information' : 'Add a child' ?></h2>
            <p>Fields marked with * are required.</p>
        </div>

        <?php if ($edit): ?>
            <a class="btn patient-outline-btn" href="children.php">
                Cancel edit
            </a>
        <?php endif; ?>
    </div>

    <?php if ($err): ?>
        <div class="patient-alert error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <?= e($err) ?>
        </div>
    <?php endif; ?>

    <form method="post" class="patient-form">
        <?= csrf() ?>

        <input
            type="hidden"
            name="id"
            value="<?= e($edit['id'] ?? '') ?>"
        >

        <div class="patient-form-grid row g-3">

            <?= fld('full_name', 'Child full name *', $d, 'text', null, true) ?>

            <?= fld('gender', 'Gender', $d, 'text', ['Male', 'Female', 'Other']) ?>

            <?= fld('dob', 'Date of birth *', $d, 'date', null, true) ?>

            <?= fld('birth_place', 'Place of birth', $d) ?>

            <?= fld('birth_cert_no', 'Birth certificate / B-Form number', $d) ?>

            <?= fld('blood_group', 'Blood group', $d, 'text', [
                'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'
            ]) ?>

            <?= fld('birth_weight', 'Birth weight (kg)', $d, 'number') ?>

            <?= fld('delivery_type', 'Delivery type', $d, 'text', [
                'Normal', 'C-section'
            ]) ?>

            <?= fld('allergies', 'Allergies', $d, 'textarea') ?>

            <?= fld('medical_conditions', 'Medical conditions', $d, 'textarea') ?>

        </div>

        <?= fld(
            'notes',
            'Additional notes (previous vaccines, reactions or doctor)',
            $d,
            'textarea',
            null,
            false,
            'col-12'
        ) ?>

        <div class="patient-form-actions">
            <button type="submit" class="btn patient-primary-btn">
                <i class="fa-solid fa-floppy-disk"></i>
                <?= $edit ? 'Update child' : 'Save child details' ?>
            </button>
        </div>
    </form>
</section>

<!-- CHILDREN LIST -->
<section class="patient-card">

    <div class="patient-section-heading">
        <div>
            <span class="patient-kicker">YOUR FAMILY</span>

            <h2>
                Registered children
                <span class="patient-count"><?= count($children) ?></span>
            </h2>

            <p>Choose a child to book a vaccination or view their report.</p>
        </div>
    </div>

    <?php if ($children): ?>

        <div class="patient-children-grid row g-3">

            <?php foreach ($children as $c): ?>

                <article class="patient-child-card col-12 col-md-6 col-xl-4">

                    <div class="patient-child-card-top">
                        <span class="patient-child-avatar">
                            <i class="fa-solid fa-child-reaching"></i>
                        </span>

                        <span class="patient-child-badge">
                            <i class="fa-solid fa-shield-heart"></i>
                            Child profile
                        </span>
                    </div>

                    <h3><?= e($c['full_name']) ?></h3>

                    <p class="patient-child-age">
                        <?= e($c['gender'] ?: 'Child') ?>
                        ·
                        <?= e(age($c['dob'])) ?>
                    </p>

                    <div class="patient-child-details">

                        <span>
                            <small>Date of birth</small>
                            <strong><?= e($c['dob']) ?></strong>
                        </span>

                        <span>
                            <small>Blood group</small>
                            <strong><?= e($c['blood_group'] ?: 'Not added') ?></strong>
                        </span>

                        <span>
                            <small>Vaccines completed</small>
                            <strong><?= (int)$c['done'] ?></strong>
                        </span>

                    </div>

                    <div class="patient-child-actions">

                        <a class="btn patient-primary-btn"
                           href="book.php?child=<?= (int)$c['id'] ?>">
                            <i class="fa-regular fa-calendar-check"></i>
                            Book
                        </a>

                        <a class="btn patient-outline-btn"
                           href="?edit=<?= (int)$c['id'] ?>">
                            <i class="fa-regular fa-pen-to-square"></i>
                            Edit
                        </a>

                        <a class="patient-report-link"
                           target="_blank"
                           rel="noopener"
                           href="<?= BASE ?>/report.php?child=<?= (int)$c['id'] ?>">
                            <i class="fa-regular fa-file-lines"></i>
                            Report
                        </a>

                    </div>

                    <form method="post"
                          class="patient-delete-form"
                          onsubmit="return confirm('Delete this child record? Related appointments may also be affected.')">

                        <?= csrf() ?>

                        <button type="submit"
                                class="patient-delete-link"
                                name="del"
                                value="<?= (int)$c['id'] ?>">

                            <i class="fa-regular fa-trash-can"></i>
                            Delete profile

                        </button>
                    </form>

                </article>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="patient-empty">
            <span><i class="fa-solid fa-children"></i></span>
            <strong>No child profiles yet</strong>
            <p>Use the form above to add your first child.</p>
        </div>

    <?php endif; ?>

</section>

<?php page_close('patient'); ?>
