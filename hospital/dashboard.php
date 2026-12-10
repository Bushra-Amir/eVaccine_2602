
<?php
require dirname(__DIR__) . '/config.php';
require_role('hospital');

// =====================================
// GET APPROVED HOSPITAL
// =====================================

$hospitalQuery = $pdo->prepare("
    SELECT h.*
    FROM users u
    JOIN hospital_requests hr ON hr.email = u.email
    JOIN hospitals h ON h.registration_no = hr.registration_no
    WHERE u.id = ?
      AND u.role = 'hospital'
      AND hr.status = 'approved'
    LIMIT 1
");

$hospitalQuery->execute([(int)$_SESSION['uid']]);
$hospital = $hospitalQuery->fetch();

page_open('Hospital Dashboard', 'hospital', 'Hospital Dashboard');

if (!$hospital) {
    http_response_code(404);
    echo '<div class="alert alert-warning">
        This hospital account is not linked to an approved hospital.
        Please contact an administrator.
    </div>';
    page_close('hospital');
    exit;
}

$hospitalId = (int)$hospital['id'];

$message = '';
$error = '';
$formData = [];

// =====================================
// DOCTOR FORM VALIDATION
// =====================================

$doctorFields = [
    'name' => 100,
    'designation' => 100,
    'job_title' => 150,
    'specialization' => 100,
    'qualification' => 150,
    'university' => 150,
    'training' => 255,
    'license_no' => 40,
    'phone' => 20,
    'email' => 120,
    'available_days' => 40
];

$validateDoctor = function ($data) use ($doctorFields) {

    $clean = [];

    foreach ($doctorFields as $field => $limit) {
        $value = trim((string)($data[$field] ?? ''));

        $length = function_exists('mb_strlen')
            ? mb_strlen($value, 'UTF-8')
            : strlen($value);

        if ($length > $limit) {
            return [
                'error' => ucfirst(str_replace('_', ' ', $field))
                    . " cannot exceed {$limit} characters."
            ];
        }

        $clean[$field] = $value === '' ? null : $value;
    }

    // Doctor name
    if (empty($clean['name']) ||
        strlen($clean['name']) < 3) {
        return ['error' => 'Doctor name must contain at least 3 characters.'];
    }

    // Email
    if ($clean['email'] !== null &&
        !filter_var($clean['email'], FILTER_VALIDATE_EMAIL)) {
        return ['error' => 'Please enter a valid email address.'];
    }

    // Pakistani mobile number: 11 digits
    if ($clean['phone'] !== null &&
        !preg_match('/^03[0-9]{9}$/', $clean['phone'])) {
        return ['error' => 'Phone number must be exactly 11 digits (03XXXXXXXXX).'];
    }

    // Experience
    $experience = trim((string)($data['experience_years'] ?? ''));

    if ($experience === '') {
        $clean['experience_years'] = null;
    } elseif (
        !ctype_digit($experience) ||
        (int)$experience < 0 ||
        (int)$experience > 50
    ) {
        return ['error' => 'Experience must be between 0 and 50 years.'];
    } else {
        $clean['experience_years'] = (int)$experience;
    }

    // Available days
    if ($clean['available_days'] !== null &&
        !valid_days($clean['available_days'])) {
        return ['error' => 'Please enter valid available days.'];
    }

    // Time validation
    $start = trim((string)($data['start_time'] ?? ''));
    $end = trim((string)($data['end_time'] ?? ''));

    foreach (['start_time' => $start, 'end_time' => $end] as $key => $time) {
        if ($time !== '' &&
            !preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/', $time)) {
            return ['error' => 'Please enter valid doctor timings.'];
        }
    }

    if (($start === '') !== ($end === '')) {
        return ['error' => 'Please enter both start time and end time.'];
    }

    if ($start !== '' && $start >= $end) {
        return ['error' => 'End time must be later than start time.'];
    }

    $clean['available_days'] =
        $clean['available_days'] ?? 'Mon-Sat';

    $clean['start_time'] = $start !== '' ? $start : null;
    $clean['end_time'] = $end !== '' ? $end : null;

    return ['data' => $clean];
};

// =====================================
// HANDLE ADD / EDIT / DELETE
// =====================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_ok()) {
        $error = 'Security verification failed. Please refresh the page.';
    } else {

        $action = $_POST['doctor_action'] ?? '';

        // DELETE DOCTOR
        if ($action === 'delete') {

            $doctorId = (int)($_POST['doctor_id'] ?? 0);

            $check = $pdo->prepare("
                SELECT id FROM doctors
                WHERE id = ? AND hospital_id = ?
            ");
            $check->execute([$doctorId, $hospitalId]);

            if (!$check->fetch()) {
                $error = 'Doctor not found in your hospital.';
            } else {

                $appointmentCheck = $pdo->prepare("
                    SELECT COUNT(*) FROM appointments
                    WHERE doctor_id = ? AND hospital_id = ?
                ");
                $appointmentCheck->execute([$doctorId, $hospitalId]);

                if ((int)$appointmentCheck->fetchColumn() > 0) {
                    $error = 'This doctor has appointment records. Cannot delete this doctor.';
                } else {
                    $delete = $pdo->prepare("
                        DELETE FROM doctors
                        WHERE id = ? AND hospital_id = ?
                    ");
                    $delete->execute([$doctorId, $hospitalId]);

                    $message = 'Doctor deleted successfully.';
                }
            }

        // ADD / UPDATE DOCTOR
        } elseif (in_array($action, ['add', 'update'], true)) {

            $formData = $_POST;

            $doctorId = (int)($_POST['doctor_id'] ?? 0);

            $result = $validateDoctor($_POST);

            if (isset($result['error'])) {

                $error = $result['error'];

            } else {

                $d = $result['data'];

                if ($action === 'add') {

                    $save = $pdo->prepare("
                        INSERT INTO doctors (
                            hospital_id,
                            name,
                            designation,
                            job_title,
                            specialization,
                            qualification,
                            university,
                            training,
                            experience_years,
                            license_no,
                            phone,
                            email,
                            available_days,
                            start_time,
                            end_time
                        ) VALUES (
                            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
                        )
                    ");

                    $save->execute([
                        $hospitalId,
                        $d['name'],
                        $d['designation'],
                        $d['job_title'],
                        $d['specialization'],
                        $d['qualification'],
                        $d['university'],
                        $d['training'],
                        $d['experience_years'],
                        $d['license_no'],
                        $d['phone'],
                        $d['email'],
                        $d['available_days'],
                        $d['start_time'],
                        $d['end_time']
                    ]);

                    $message = 'Doctor added successfully.';

                } else {

                    $check = $pdo->prepare("
                        SELECT id FROM doctors
                        WHERE id = ? AND hospital_id = ?
                    ");
                    $check->execute([$doctorId, $hospitalId]);

                    if (!$check->fetch()) {

                        $error = 'Doctor not found in your hospital.';

                    } else {

                        $update = $pdo->prepare("
                            UPDATE doctors SET
                                name = ?,
                                designation = ?,
                                job_title = ?,
                                specialization = ?,
                                qualification = ?,
                                university = ?,
                                training = ?,
                                experience_years = ?,
                                license_no = ?,
                                phone = ?,
                                email = ?,
                                available_days = ?,
                                start_time = ?,
                                end_time = ?
                            WHERE id = ? AND hospital_id = ?
                        ");

                        $update->execute([
                            $d['name'],
                            $d['designation'],
                            $d['job_title'],
                            $d['specialization'],
                            $d['qualification'],
                            $d['university'],
                            $d['training'],
                            $d['experience_years'],
                            $d['license_no'],
                            $d['phone'],
                            $d['email'],
                            $d['available_days'],
                            $d['start_time'],
                            $d['end_time'],
                            $doctorId,
                            $hospitalId
                        ]);

                        $message = 'Doctor updated successfully.';
                    }
                }
            }

        } else {
            $error = 'Invalid doctor action.';
        }

        // POST REDIRECT AFTER SUCCESS
        if ($message !== '') {
            header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?saved=1');
            exit;
        }
    }
}

// =====================================
// SUCCESS MESSAGE AFTER REDIRECT
// =====================================

if (isset($_GET['saved'])) {
    $message = 'Doctor information updated successfully.';
}

// =====================================
// EDIT DOCTOR DATA
// =====================================

$editDoctor = null;

if (isset($_GET['edit']) && (int)$_GET['edit'] > 0) {

    $editQuery = $pdo->prepare("
        SELECT * FROM doctors
        WHERE id = ? AND hospital_id = ?
        LIMIT 1
    ");

    $editQuery->execute([
        (int)$_GET['edit'],
        $hospitalId
    ]);

    $editDoctor = $editQuery->fetch();

    if (!$editDoctor) {
        $error = 'Doctor not found.';
    }
}

if ($editDoctor && !$formData) {
    $formData = $editDoctor;
}

// =====================================
// GET HOSPITAL DOCTORS
// =====================================

$doctorQuery = $pdo->prepare("
    SELECT * FROM doctors
    WHERE hospital_id = ?
    ORDER BY id DESC
");

$doctorQuery->execute([$hospitalId]);
$doctors = $doctorQuery->fetchAll();

// =====================================
// GET APPOINTMENTS
// =====================================

$appointments = $pdo->prepare("
    SELECT a.*, u.name AS patient,
           c.full_name AS child_name,
           v.name AS vaccine,
           d.name AS doctor
    FROM appointments a
    JOIN users u ON u.id = a.user_id
    LEFT JOIN children c ON c.id = a.child_id
    JOIN vaccines v ON v.id = a.vaccine_id
    LEFT JOIN doctors d ON d.id = a.doctor_id
    WHERE a.hospital_id = ?
    ORDER BY a.appt_date DESC, a.appt_time DESC
    LIMIT 50
");

$appointments->execute([$hospitalId]);
$rows = $appointments->fetchAll();

?>

<!-- =====================================
     HOSPITAL HEADER
===================================== -->

<div class="patient-page-heading">
    <div>
        <span class="patient-kicker">HOSPITAL PORTAL</span>
        <h1><?= e($hospital['name']) ?></h1>
        <p>
            <?= e($hospital['city'] ?? '') ?>
            ·
            <?= e($hospital['working_days'] ?? '') ?>
        </p>
    </div>

    <span class="patient-heading-icon">
        <i class="fa-solid fa-hospital"></i>
    </span>
</div>

<!-- =====================================
     DASHBOARD CARDS
===================================== -->

<div class="row g-3 mb-4">

    <div class="col-12 col-sm-4">
        <section class="patient-card h-100">
            <span class="patient-kicker">APPOINTMENTS</span>
            <h2><?= count($rows) ?></h2>
            <p>Recent hospital appointments.</p>
        </section>
    </div>

    <div class="col-12 col-sm-4">
        <section class="patient-card h-100">
            <span class="patient-kicker">DOCTORS</span>
            <h2><?= count($doctors) ?></h2>
            <p>Doctors registered at your hospital.</p>
        </section>
    </div>

    <div class="col-12 col-sm-4">
        <section class="patient-card h-100">
            <span class="patient-kicker">CONTACT</span>
            <h2 class="h5">
                <?= e($hospital['phone'] ?? 'Not provided') ?>
            </h2>
            <p><?= e($hospital['address'] ?? '') ?></p>
        </section>
    </div>

</div>

<!-- =====================================
     NOTIFICATIONS
===================================== -->

<?php if ($message): ?>
    <div class="alert alert-success">
        <?= e($message) ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<!-- =====================================
     ADD / EDIT DOCTOR FORM
===================================== -->

<section class="patient-card mb-4">

    <div class="patient-section-heading">
        <div>
            <h2>
                <?= $editDoctor ? 'Edit Doctor' : 'Add New Doctor' ?>
            </h2>
            <p>Register and manage doctors for your hospital.</p>
        </div>
    </div>

    <form method="POST" action="">

        <?= csrf() ?>

        <input type="hidden"
               name="doctor_action"
               value="<?= $editDoctor ? 'update' : 'add' ?>">

        <?php if ($editDoctor): ?>
            <input type="hidden"
                   name="doctor_id"
                   value="<?= (int)$editDoctor['id'] ?>">
        <?php endif; ?>

        <div class="row">

            <div class="col-12 col-md-6 mb-3">
                <label class="form-label">Doctor Name *</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       minlength="3"
                       maxlength="100"
                       required
                       value="<?= e($formData['name'] ?? '') ?>"
                       placeholder="Enter doctor name">
            </div>

            <div class="col-12 col-md-6 mb-3">
                <label class="form-label">Designation</label>
                <input type="text"
                       name="designation"
                       class="form-control"
                       maxlength="100"
                       value="<?= e($formData['designation'] ?? '') ?>"
                       placeholder="e.g. Senior Consultant">
            </div>

            <div class="col-12 col-md-6 mb-3">
                <label class="form-label">Job Title</label>
                <input type="text"
                       name="job_title"
                       class="form-control"
                       maxlength="150"
                       value="<?= e($formData['job_title'] ?? '') ?>"
                       placeholder="Enter job title">
            </div>

            <div class="col-12 col-md-6 mb-3">
                <label class="form-label">Specialization</label>
                <input type="text"
                       name="specialization"
                       class="form-control"
                       maxlength="100"
                       value="<?= e($formData['specialization'] ?? '') ?>"
                       placeholder="e.g. Paediatrics">
            </div>

            <div class="col-12 col-md-6 mb-3">
                <label class="form-label">Qualification</label>
                <input type="text"
                       name="qualification"
                       class="form-control"
                       maxlength="150"
                       value="<?= e($formData['qualification'] ?? '') ?>"
                       placeholder="e.g. MBBS, FCPS">
            </div>

            <div class="col-12 col-md-6 mb-3">
                <label class="form-label">University</label>
                <input type="text"
                       name="university"
                       class="form-control"
                       maxlength="150"
                       value="<?= e($formData['university'] ?? '') ?>"
                       placeholder="Enter university name">
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">Training</label>
                <textarea name="training"
                          class="form-control"
                          maxlength="255"
                          rows="2"
                          placeholder="Enter professional training"><?= e($formData['training'] ?? '') ?></textarea>
            </div>

            <div class="col-12 col-md-6 mb-3">
                <label class="form-label">Experience (Years)</label>
                <input type="number"
                       name="experience_years"
                       class="form-control"
                       min="0"
                       max="50"
                       value="<?= e($formData['experience_years'] ?? '') ?>"
                       placeholder="0 - 50 years">
            </div>

            <div class="col-12 col-md-6 mb-3">
                <label class="form-label">License Number</label>
                <input type="text"
                       name="license_no"
                       class="form-control"
                       maxlength="40"
                       value="<?= e($formData['license_no'] ?? '') ?>"
                       placeholder="Enter license number">
            </div>

            <div class="col-12 col-md-6 mb-3">
                <label class="form-label">Phone Number</label>
                <input type="tel"
                       name="phone"
                       class="form-control"
                       maxlength="11"
                       minlength="11"
                       pattern="03[0-9]{9}"
                       value="<?= e($formData['phone'] ?? '') ?>"
                       placeholder="03XXXXXXXXX">
                <small class="text-muted">Exactly 11 digits.</small>
            </div>

            <div class="col-12 col-md-6 mb-3">
                <label class="form-label">Email Address</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       maxlength="120"
                       value="<?= e($formData['email'] ?? '') ?>"
                       placeholder="doctor@example.com">
            </div>

            <div class="col-12 col-md-6 mb-3">
                <label class="form-label">Available Days</label>
                <input type="text"
                       name="available_days"
                       class="form-control"
                       maxlength="40"
                       value="<?= e($formData['available_days'] ?? 'Mon-Sat') ?>"
                       placeholder="Mon-Sat">
            </div>

            <div class="col-12 col-md-3 mb-3">
                <label class="form-label">Start Time</label>
                <input type="time"
                       name="start_time"
                       class="form-control"
                       value="<?= e(isset($formData['start_time']) ? substr((string)$formData['start_time'], 0, 5) : '') ?>">
            </div>

            <div class="col-12 col-md-3 mb-3">
                <label class="form-label">End Time</label>
                <input type="time"
                       name="end_time"
                       class="form-control"
                       value="<?= e(isset($formData['end_time']) ? substr((string)$formData['end_time'], 0, 5) : '') ?>">
            </div>

        </div>

        <div class="d-flex flex-wrap gap-2">

            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                <?= $editDoctor ? 'Update Doctor' : 'Save Doctor' ?>
            </button>

            <?php if ($editDoctor): ?>
                <a href="<?= e(strtok($_SERVER['REQUEST_URI'], '?')) ?>"
                   class="btn btn-outline-secondary">
                    Cancel
                </a>
            <?php endif; ?>

        </div>

    </form>

</section>

<!-- =====================================
     DOCTORS LIST
===================================== -->

<section class="patient-card mb-4">

    <div class="patient-section-heading">
        <div>
            <h2>Manage Doctors</h2>
            <p>All doctors registered in your hospital.</p>
        </div>
    </div>

    <?php if ($doctors): ?>

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead>
                    <tr>
                        <th>Doctor</th>
                        <th>Specialization</th>
                        <th>Qualification</th>
                        <th>Experience</th>
                        <th>Phone</th>
                        <th>Availability</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($doctors as $doctor): ?>

                    <tr>

                        <td>
                            <strong><?= e($doctor['name']) ?></strong>
                            <div class="small text-muted">
                                <?= e($doctor['designation'] ?? '') ?>
                            </div>
                        </td>

                        <td><?= e($doctor['specialization'] ?? '—') ?></td>

                        <td><?= e($doctor['qualification'] ?? '—') ?></td>

                        <td>
                            <?= $doctor['experience_years'] !== null
                                ? e($doctor['experience_years']) . ' years'
                                : '—' ?>
                        </td>

                        <td><?= e($doctor['phone'] ?? '—') ?></td>

                        <td>
                            <?= e($doctor['available_days'] ?? '—') ?>
                            <div class="small text-muted">
                                <?= e($doctor['start_time'] ?? '') ?>
                                -
                                <?= e($doctor['end_time'] ?? '') ?>
                            </div>
                        </td>

                        <td>
                            <div class="d-flex gap-2">

                                <a href="?edit=<?= (int)$doctor['id'] ?>"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fa-solid fa-pen"></i>
                                    Edit
                                </a>

                                <form method="POST"
                                      action=""
                                      onsubmit="return confirm('Are you sure you want to delete this doctor?');">

                                    <?= csrf() ?>

                                    <input type="hidden"
                                           name="doctor_action"
                                           value="delete">

                                    <input type="hidden"
                                           name="doctor_id"
                                           value="<?= (int)$doctor['id'] ?>">

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger">
                                        <i class="fa-solid fa-trash"></i>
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

    <?php else: ?>

        <div class="patient-empty">
            <strong>No doctors registered yet.</strong>
            <p>Use the form above to add your first doctor.</p>
        </div>

    <?php endif; ?>

</section>

<!-- =====================================
     RECENT APPOINTMENTS
===================================== -->

<section class="patient-card">

    <div class="patient-section-heading">
        <div>
            <h2>Recent Appointments</h2>
            <p>Appointment status is managed by the vaccination administrator.</p>
        </div>
    </div>

    <?php if ($rows): ?>

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Child</th>
                        <th>Vaccine</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($rows as $row): ?>

                    <tr>
                        <td><?= e($row['patient']) ?></td>
                        <td><?= e($row['child_name'] ?: '—') ?></td>
                        <td><?= e($row['vaccine']) ?></td>
                        <td><?= e($row['doctor'] ?: '—') ?></td>
                        <td><?= e(date('d M Y', strtotime($row['appt_date']))) ?></td>
                        <td><?= badge($row['status']) ?></td>
                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <div class="patient-empty">
            <strong>No appointments yet.</strong>
            <p>Bookings for this hospital will appear here.</p>
        </div>

    <?php endif; ?>

</section>

<?php page_close('hospital'); ?>
