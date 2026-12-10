
<?php
require '../config.php';
require_role('admin');

$cols = [
    'name',
    'city',
    'address',
    'phone',
    'open_time',
    'close_time',
    'working_days'
];

/* HANDLE HOSPITAL IMAGE UPLOAD */
function uploadHospitalImage() {

    if (
        !isset($_FILES['hospital_image']) ||
        $_FILES['hospital_image']['error'] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    $file = $_FILES['hospital_image'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Image upload failed. Please try again.');
    }

    if ($file['size'] > 3 * 1024 * 1024) {
        throw new Exception('Image size must be less than 3 MB.');
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        throw new Exception('Invalid image upload.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowed[$mime]) || !getimagesize($file['tmp_name'])) {
        throw new Exception('Only JPG, PNG and WEBP images are allowed.');
    }

    $folder = __DIR__ . '/../assets/uploads/hospitals/';

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

    if (!move_uploaded_file($file['tmp_name'], $folder . $filename)) {
        throw new Exception('Unable to save hospital image.');
    }

    return 'assets/uploads/hospitals/' . $filename;
}

/* HANDLE FORM SUBMISSIONS */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {

    // DELETE HOSPITAL
    if (isset($_POST['del'])) {
        try {
            $pdo->prepare('DELETE FROM hospitals WHERE id=?')
                ->execute([(int)$_POST['del']]);

            flash('Hospital deleted successfully.');

        } catch (PDOException $ex) {
            flash('This hospital has appointment records and cannot be deleted.');
        }

        header('Location: hospitals.php');
        exit;
    }

    // GET FORM VALUES
    $v = [];

    foreach ($cols as $c) {
        $value = trim($_POST[$c] ?? '');
        $v[] = $value === '' ? null : $value;
    }

    $data = array_combine($cols, $v);
    $error = null;

    // VALIDATION
    if ($error = too_long($data)) {

    } elseif ($data['name'] === null) {
        $error = 'Hospital name is required.';

    } elseif (
        $data['phone'] !== null &&
        !valid_phone($data['phone'])
    ) {
        $error = 'Please enter a valid phone number.';

    } elseif (
        $data['working_days'] !== null &&
        !valid_days($data['working_days'])
    ) {
        $error = 'Working days should look like Mon-Sat or Mon-Fri, Sun.';

    } elseif (
        empty($data['open_time']) ||
        empty($data['close_time']) ||
        $data['open_time'] >= $data['close_time']
    ) {
        $error = 'Please enter valid opening and closing times.';
    }

    if ($error !== null) {
        flash($error);
        header('Location: hospitals.php');
        exit;
    }

    // UPDATE OR ADD HOSPITAL
    $newImagePath = null;

    try {

        // Upload new image if selected
        $newImagePath = uploadHospitalImage();

        if (!empty($_POST['id'])) {

            $hospitalId = (int)$_POST['id'];

            if ($newImagePath !== null) {

                $sql = 'UPDATE hospitals SET '
                    . implode('=?,', $cols)
                    . '=?, image_path=? WHERE id=?';

                $params = [...$v, $newImagePath, $hospitalId];

            } else {

                $sql = 'UPDATE hospitals SET '
                    . implode('=?,', $cols)
                    . '=? WHERE id=?';

                $params = [...$v, $hospitalId];
            }

            $pdo->prepare($sql)->execute($params);

            flash('Hospital updated successfully.');

        } else {

            $sql = 'INSERT INTO hospitals('
                . implode(',', $cols)
                . ', image_path) VALUES(?,?,?,?,?,?,?,?)';

            $pdo->prepare($sql)->execute([
                ...$v,
                $newImagePath
            ]);

            flash('Hospital added successfully.');
        }

    } catch (Throwable $ex) {

        // Remove newly uploaded image if saving failed
        if ($newImagePath !== null) {
            $fullPath = __DIR__ . '/../' . $newImagePath;

            if (is_file($fullPath)) {
                unlink($fullPath);
            }
        }

        error_log('Hospital Save Error: ' . $ex->getMessage());

        flash(
            $ex instanceof Exception
                ? $ex->getMessage()
                : 'Unable to save hospital details. Please check the information.'
        );
    }

    header('Location: hospitals.php');
    exit;
}

/* LOAD HOSPITAL FOR EDIT */
$edit = null;

if (isset($_GET['edit'])) {
    $q = $pdo->prepare('SELECT * FROM hospitals WHERE id=?');
    $q->execute([(int)$_GET['edit']]);
    $edit = $q->fetch();
}

if ($edit) {
    $edit['open_time'] = substr($edit['open_time'], 0, 5);
    $edit['close_time'] = substr($edit['close_time'], 0, 5);
}

/* OPEN PAGE */
page_open('Manage Hospitals', 'admin', 'Manage Hospitals');
?>

<style>
.hospital-image-upload {
    margin: 18px 0;
    padding: 18px;
    border: 2px dashed #087f8c;
    border-radius: 14px;
    background: #effafa;
}

.hospital-image-upload label {
    display: block;
    font-weight: 700;
    color: #07536b;
    margin-bottom: 10px;
}

.hospital-image-upload input {
    width: 100%;
    padding: 10px;
    background: white;
    border-radius: 8px;
}

.hospital-image-preview {
    width: 150px;
    height: 105px;
    object-fit: cover;
    border-radius: 12px;
    margin-top: 12px;
    border: 2px solid #d5eeee;
}

.hospital-image-small {
    width: 65px;
    height: 55px;
    object-fit: cover;
    border-radius: 8px;
}

.hospital-table-wrap {
    overflow-x: auto;
}

.hospital-management-table {
    min-width: 850px;
}
</style>

<!-- ADD / EDIT HOSPITAL -->
<div class="card hospital-form-card">

    <h2><?= $edit ? 'Update Hospital' : 'Add Hospital' ?></h2>

    <form method="post" enctype="multipart/form-data">
        <?= csrf() ?>

        <input
            type="hidden"
            name="id"
            value="<?= e($edit['id'] ?? '') ?>"
        >

        <div class="row">

            <?= fld('name', 'Hospital Name *', $edit ?: [], 'text', null, true) ?>

            <?= fld('city', 'City', $edit ?: []) ?>

            <?= fld('address', 'Address', $edit ?: []) ?>

            <?= fld('phone', 'Phone', $edit ?: [], 'tel') ?>

            <?= fld(
                'open_time',
                'Opening Time',
                $edit ?: ['open_time' => '09:00'],
                'time',
                null,
                true
            ) ?>

            <?= fld(
                'close_time',
                'Closing Time',
                $edit ?: ['close_time' => '17:00'],
                'time',
                null,
                true
            ) ?>

            <?= fld(
                'working_days',
                'Working Days (e.g. Mon-Sat)',
                $edit ?: ['working_days' => 'Mon-Sat']
            ) ?>

        </div>

        <!-- HOSPITAL IMAGE -->
        <div class="hospital-image-upload">

            <label for="hospital_image">
                <i class="fa-solid fa-image"></i>
                Hospital Picture
            </label>

            <input
                type="file"
                name="hospital_image"
                id="hospital_image"
                accept="image/jpeg,image/png,image/webp"
            >

            <small>
                JPG, PNG or WEBP. Maximum size: 3 MB.
                <?= $edit ? 'Select a new picture only if you want to change the current one.' : '' ?>
            </small>

            <?php if (!empty($edit['image_path'])): ?>
                <div>
                    <p><strong>Current Picture:</strong></p>
                    <img
                        src="<?= BASE . '/' . e($edit['image_path']) ?>"
                        class="hospital-image-preview"
                        alt="Current hospital picture"
                    >
                </div>
            <?php endif; ?>

            <div id="hospitalPreviewBox" style="display:none;">
                <p><strong>New Picture Preview:</strong></p>
                <img
                    id="hospitalPreview"
                    class="hospital-image-preview"
                    alt="New hospital picture preview"
                >
            </div>

        </div>

        <br>

        <button type="submit" class="btn">
            <?= $edit ? 'Update Hospital' : 'Save Hospital' ?>
        </button>

        <?php if ($edit): ?>
            <a href="hospitals.php" class="btn out">Cancel</a>
        <?php endif; ?>

    </form>
</div>

<!-- REGISTERED HOSPITALS -->
<div class="card hospital-list-card">

    <h2>Registered Hospitals</h2>

    <div class="hospital-table-wrap">

        <table class="hospital-management-table">

            <thead>
                <tr>
                    <th>Picture</th>
                    <th>Hospital Name</th>
                    <th>City</th>
                    <th>Timings</th>
                    <th>Doctors</th>
                    <th>Vaccines</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php
            $hospitals = $pdo->query("
                SELECT
                    h.*,

                    (SELECT COUNT(*)
                     FROM doctors
                     WHERE hospital_id = h.id) AS nd,

                    (SELECT COUNT(*)
                     FROM hospital_vaccines
                     WHERE hospital_id = h.id AND stock > 0) AS nv

                FROM hospitals h
                ORDER BY h.name
            ");

            foreach ($hospitals as $h):
                $hasImage = !empty($h['image_path']) &&
                    is_file(__DIR__ . '/../' . $h['image_path']);
            ?>

                <tr>

                    <td>
                        <?php if ($hasImage): ?>
                            <img
                                src="<?= BASE . '/' . e($h['image_path']) ?>"
                                class="hospital-image-small"
                                alt="Hospital picture"
                            >
                        <?php else: ?>
                            <span>—</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <a
                            href="hospital.php?id=<?= (int)$h['id'] ?>"
                            class="hospital-name-link"
                        >
                            <?= e($h['name']) ?>
                        </a>
                    </td>

                    <td><?= e($h['city']) ?></td>

                    <td>
                        <?= e($h['working_days']) ?>,
                        <?= e(substr($h['open_time'], 0, 5)) ?>
                        -
                        <?= e(substr($h['close_time'], 0, 5)) ?>
                    </td>

                    <td>
                        <span class="hospital-count">
                            <?= (int)$h['nd'] ?>
                        </span>
                    </td>

                    <td>
                        <span class="hospital-count">
                            <?= (int)$h['nv'] ?>
                        </span>
                    </td>

                    <td class="hospital-action-cell">

                        <div class="hospital-actions">

                            <a
                                class="btn sm green"
                                href="hospital.php?id=<?= (int)$h['id'] ?>"
                            >
                                Vaccines &amp; Doctors
                            </a>

                            <a
                                class="btn sm"
                                href="?edit=<?= (int)$h['id'] ?>"
                            >
                                Edit
                            </a>

                            <form
                                method="post"
                                class="hospital-delete-form"
                                onsubmit="return confirm('Are you sure you want to delete this hospital?')"
                            >
                                <?= csrf() ?>

                                <button
                                    type="submit"
                                    class="btn sm red"
                                    name="del"
                                    value="<?= (int)$h['id'] ?>"
                                >
                                    Delete
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>
</div>

<script>
document.getElementById('hospital_image').addEventListener('change', function () {

    const file = this.files[0];
    const previewBox = document.getElementById('hospitalPreviewBox');
    const preview = document.getElementById('hospitalPreview');

    if (!file) {
        previewBox.style.display = 'none';
        return;
    }

    const allowed = ['image/jpeg', 'image/png', 'image/webp'];

    if (!allowed.includes(file.type)) {
        alert('Only JPG, PNG and WEBP images are allowed.');
        this.value = '';
        previewBox.style.display = 'none';
        return;
    }

    if (file.size > 3 * 1024 * 1024) {
        alert('Image must be less than 3 MB.');
        this.value = '';
        previewBox.style.display = 'none';
        return;
    }

    preview.src = URL.createObjectURL(file);
    previewBox.style.display = 'block';
});
</script>

<?php page_close('admin'); ?>
