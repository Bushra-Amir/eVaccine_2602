<style>

/* Profile Heading Icon Alignment */
.patient-page-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.patient-heading-icon {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Remove Sidebar Link Underline */
.patient-sidebar a {
    text-decoration: none !important;
}

.patient-sidebar a:hover {
    text-decoration: none !important;
}

</style>
<?php
require '../config.php';
require_role('patient');

$uploadError = '';

if (csrf_ok() && trim($_POST['name'] ?? '') !== '') {

  $name = trim($_POST['name']);
  $phone = trim($_POST['phone'] ?? '');

  // Profile Image Upload
  $profileImage = null;

  if (!empty($_FILES['profile_image']['name'])) {

    $file = $_FILES['profile_image'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
      $uploadError = 'Image upload failed. Please try again.';
    }
    elseif ($file['size'] > 2 * 1024 * 1024) {
      $uploadError = 'Image size must be less than 2MB.';
    }
    else {

      $finfo = new finfo(FILEINFO_MIME_TYPE);
      $mime = $finfo->file($file['tmp_name']);

      $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
      ];

      if (!isset($allowedTypes[$mime])) {
        $uploadError = 'Only JPG, PNG and WEBP images are allowed.';
      }
      else {

        $uploadDir = __DIR__ . '/../uploads/patients/';

        if (!is_dir($uploadDir)) {
          mkdir($uploadDir, 0755, true);
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];

        if (move_uploaded_file($file['tmp_name'], $uploadDir . $fileName)) {
          $profileImage = 'uploads/patients/' . $fileName;
        }
        else {
          $uploadError = 'Unable to save profile image.';
        }
      }
    }
  }

  if ($uploadError === '') {

    if ($profileImage !== null) {

      $pdo->prepare('UPDATE users SET name=?, phone=?, profile_image=? WHERE id=?')
          ->execute([$name, $phone, $profileImage, $_SESSION['uid']]);

    } else {

      $pdo->prepare('UPDATE users SET name=?, phone=? WHERE id=?')
          ->execute([$name, $phone, $_SESSION['uid']]);

    }

    $_SESSION['name'] = $name;

    flash('Profile updated successfully.');
    header('Location: profile.php');
    exit;
  }
}

$u = $pdo->prepare('SELECT * FROM users WHERE id=?');
$u->execute([$_SESSION['uid']]);
$u = $u->fetch();

page_open('My Profile', 'patient', 'My Profile');
?>

<div class="patient-page-heading"
     style="display:flex; align-items:center; justify-content:space-between; gap:20px;">

  <div>
    <span class="patient-kicker">ACCOUNT SETTINGS</span>
    <h1>My Profile</h1>
    <p>Manage the contact information connected to your patient account.</p>
  </div>

  <span class="patient-heading-icon"
        style="flex-shrink:0; display:flex; align-items:center; justify-content:center;">
    <i class="fa-regular fa-user"></i>
  </span>

</div>

<section class="patient-card patient-profile-card">

  <div class="patient-profile-banner">

    <span style="width:75px;height:75px;border-radius:50%;overflow:hidden;display:flex;align-items:center;justify-content:center;background:#fff;flex-shrink:0;">

      <?php if (!empty($u['profile_image'])): ?>

        <img
          src="../<?= e($u['profile_image']) ?>"
          alt="Profile Picture"
          style="width:100%;height:100%;object-fit:cover;"
        >

      <?php else: ?>

        <i class="fa-solid fa-user" style="font-size:30px;"></i>

      <?php endif; ?>

    </span>

    <div>
      <strong><?= e($u['name'] ?? '') ?></strong>
      <small>Parent / Patient account</small>
    </div>

  </div>

  <?php if ($uploadError !== ''): ?>
    <div class="alert alert-danger mt-3">
      <?= e($uploadError) ?>
    </div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" class="patient-form">

    <?= csrf() ?>

    <div class="patient-form-grid row g-3">

      <div class="col-12">

        <label for="profile_image">Profile Picture</label>

        <input
          class="form-control"
          id="profile_image"
          name="profile_image"
          type="file"
          accept="image/jpeg,image/png,image/webp"
        >

        <small class="patient-field-help">
          Upload JPG, PNG or WEBP image (Maximum 2MB).
        </small>

      </div>

      <div class="col-12 col-md-6">

        <label for="name">Full name <em>*</em></label>

        <input
          class="form-control"
          id="name"
          name="name"
          value="<?= e($u['name'] ?? '') ?>"
          placeholder="Enter your full name"
          required
        >

      </div>

      <div class="col-12 col-md-6">

        <label for="email">Email address</label>

        <input
          class="form-control"
          id="email"
          type="email"
          value="<?= e($u['email'] ?? '') ?>"
          disabled
        >

        <small class="patient-field-help">
          Email address cannot be changed here.
        </small>

      </div>

      <div class="col-12 col-md-6">

        <label for="phone">Phone number</label>

        <input
          class="form-control"
          id="phone"
          name="phone"
          type="tel"
          value="<?= e($u['phone'] ?? '') ?>"
          placeholder="Enter contact number"
        >

      </div>

    </div>

    <div class="patient-form-actions">

      <button class="btn patient-primary-btn">
        <i class="fa-solid fa-floppy-disk"></i>
        Save changes
      </button>

    </div>

  </form>

</section>

<?php page_close('patient'); ?>
