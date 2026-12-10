```php
<?php
require '../config.php';
require_role('patient');
$uid = (int)$_SESSION['uid'];

$cols = ['father_name','father_cnic','father_occupation','father_phone','mother_name','mother_cnic','mother_occupation','mother_phone','address','city','emergency_name','emergency_relation','emergency_phone','family_members','siblings'];

if (csrf_ok()) {
  $v = array_map(fn($c) => ($x = trim($_POST[$c] ?? '')) === '' ? null : $x, $cols);
  $pdo->prepare('INSERT INTO family(user_id,' . implode(',', $cols) . ') VALUES(?, ' . implode(',', array_fill(0, count($cols), '?')) . ')
    ON DUPLICATE KEY UPDATE ' . implode(',', array_map(fn($c) => "$c=VALUES($c)", $cols)))->execute([$uid, ...$v]);
  flash('Family details saved successfully.');
  header('Location: family.php');
  exit;
}

$d = $pdo->prepare('SELECT * FROM family WHERE user_id=?');
$d->execute([$uid]);
$d = $d->fetch() ?: [];

page_open('Family Details', 'patient', 'Family Details');
?>

<div class="patient-page-heading">
  <div>
    <span class="patient-kicker">PARENT & GUARDIAN INFORMATION</span>
    <h1>Family Details</h1>
    <p>Keep parent, guardian and emergency contact information up to date.</p>
  </div>
  <span class="patient-heading-icon">
    <i class="fa-solid fa-people-roof"></i>
  </span>
</div>

<form method="post" class="patient-card patient-form">

  <?= csrf() ?>

  <div class="patient-form-section">
    <div class="patient-form-section-title">
      <span><i class="fa-solid fa-person"></i></span>
      <div>
        <h2>Father / Guardian details</h2>
        <p>Primary parent or guardian information.</p>
      </div>
    </div>

    <div class="patient-form-grid row g-3">
      <?= fld('father_name', 'Full name', $d) ?>
      <?= fld('father_cnic', 'CNIC', $d) ?>
      <?= fld('father_occupation', 'Occupation', $d) ?>
      <?= fld('father_phone', 'Phone number', $d) ?>
    </div>
  </div>

  <div class="patient-form-section">
    <div class="patient-form-section-title">
      <span><i class="fa-solid fa-person-dress"></i></span>
      <div>
        <h2>Mother details</h2>
        <p>Mother's contact information.</p>
      </div>
    </div>

    <div class="patient-form-grid row g-3">
      <?= fld('mother_name', 'Full name', $d) ?>
      <?= fld('mother_cnic', 'CNIC', $d) ?>
      <?= fld('mother_occupation', 'Occupation', $d) ?>
      <?= fld('mother_phone', 'Phone number', $d) ?>
    </div>
  </div>

  <div class="patient-form-section">
    <div class="patient-form-section-title">
      <span><i class="fa-solid fa-house"></i></span>
      <div>
        <h2>Address & emergency contact</h2>
        <p>Where to reach your family in case of need.</p>
      </div>
    </div>

    <div class="patient-form-grid row g-3">
      <?= fld('address', 'Home address', $d) ?>
      <?= fld('city', 'City', $d) ?>
      <?= fld('emergency_name', 'Emergency contact name', $d) ?>
      <?= fld('emergency_relation', 'Relation', $d) ?>
      <?= fld('emergency_phone', 'Emergency phone', $d) ?>
      <?= fld('family_members', 'Total family members', $d, 'number') ?>
    </div>

    <div class="row g-3">
      <?= fld('siblings', 'Other family members / siblings (names and ages)', $d, 'textarea', null, false, 'col-12') ?>
    </div>
  </div>

  <div class="patient-form-actions">
    <button class="btn patient-primary-btn">
      <i class="fa-solid fa-floppy-disk"></i> Save family details
    </button>
  </div>

</form>

<?php page_close('patient'); ?>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // CNIC: Maximum 20 digits
    ['father_cnic', 'mother_cnic'].forEach(function (name) {

        const input = document.querySelector('[name="' + name + '"]');

        if (input) {
            input.setAttribute('maxlength', '20');

            input.addEventListener('input', function () {
                this.value = this.value.replace(/\D/g, '').slice(0, 20);
            });
        }

    });

    // Phone Numbers: Maximum 15 digits
    ['father_phone', 'mother_phone', 'emergency_phone'].forEach(function (name) {

        const input = document.querySelector('[name="' + name + '"]');

        if (input) {
            input.setAttribute('maxlength', '15');

            input.addEventListener('input', function () {
                this.value = this.value.replace(/\D/g, '').slice(0, 15);
            });
        }

    });

});
</script>
```



