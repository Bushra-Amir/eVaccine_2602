
<?php
require 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Hospital Registration | E-Vaccination</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="icon" type="image/svg+xml" href="<?= BASE ?>/assets/favicon.svg">
<link rel="stylesheet" href="<?= BASE ?>/assets/style.css?v=19">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>
:root {
    --reg-ocean: #087f8c;
    --reg-teal: #12b8ad;
    --reg-navy: #092f49;
    --reg-light: #eaf8fa;
}

body {
    min-height: 100vh;
    margin: 0;
    padding: 35px 15px;
    font-family: 'Segoe UI', Arial, sans-serif;
    background:
        radial-gradient(circle at 10% 15%, rgba(18,184,173,.19), transparent 35%),
        radial-gradient(circle at 90% 85%, rgba(8,127,140,.16), transparent 35%),
        linear-gradient(135deg,#eaf8fa,#d9eff4,#f5fbff);
    overflow-x: hidden;
}

/* Animated background */
.hreg-bg {
    position: fixed;
    inset: 0;
    pointer-events: none;
    overflow: hidden;
    z-index: 0;
}

.hreg-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(2px);
    animation: hregFloat 12s ease-in-out infinite alternate;
}

.hreg-orb.one {
    width: 300px;
    height: 300px;
    background: rgba(18,184,173,.13);
    top: -100px;
    left: -80px;
}

.hreg-orb.two {
    width: 380px;
    height: 380px;
    background: rgba(8,127,140,.10);
    bottom: -150px;
    right: -100px;
    animation-delay: -5s;
}

.hreg-orb.three {
    width: 140px;
    height: 140px;
    background: rgba(40,170,200,.12);
    top: 45%;
    left: 45%;
    animation-delay: -3s;
}

.hreg-bg-icon {
    position: absolute;
    color: rgba(8,127,140,.12);
    animation: hregIconFloat 9s ease-in-out infinite;
}

.hreg-bg-icon.i1 {top: 12%;left: 8%;font-size: 38px;}
.hreg-bg-icon.i2 {top: 65%;left: 5%;font-size: 30px;animation-delay: -3s;}
.hreg-bg-icon.i3 {top: 20%;right: 8%;font-size: 42px;animation-delay: -5s;}
.hreg-bg-icon.i4 {bottom: 10%;right: 12%;font-size: 35px;animation-delay: -2s;}

@keyframes hregFloat {
    from {transform: translate(0,0) scale(1);}
    to {transform: translate(35px,35px) scale(1.12);}
}

@keyframes hregIconFloat {
    0%,100% {transform: translateY(0) rotate(-8deg);}
    50% {transform: translateY(-22px) rotate(8deg);}
}

/* Main layout */
.hreg-container {
    max-width: 1150px;
    margin: auto;
    position: relative;
    z-index: 2;
}

.hreg-layout {
    align-items: stretch;
}

.hreg-brand-bar {
    max-width: 1150px;
    margin: 0 auto 22px;
    padding: 14px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    border-radius: 16px;
    background: linear-gradient(105deg, #042a3d, #056f80 65%, #0d9488);
    box-shadow: 0 7px 25px rgba(3,47,65,.2);
}

.hreg-brand-bar .logo {
    width: auto;
    justify-content: flex-start;
}

.hreg-brand-bar .btn {
    white-space: nowrap;
}

/* Left panel */
.hreg-welcome {
    position: relative;
    overflow: hidden;
    padding: 42px 32px;
    border-radius: 25px;
    color: white;
    background: linear-gradient(145deg,#092f49,#07536b 60%,#087f8c);
    box-shadow: 0 20px 55px rgba(7,65,85,.20);
    display: flex;
    flex-direction: column;
    justify-content: center;
    animation: hregEnter .8s ease both;
}

.hreg-welcome::before {
    content: "";
    position: absolute;
    width: 280px;
    height: 280px;
    border: 1px solid rgba(255,255,255,.13);
    border-radius: 50%;
    top: -100px;
    right: -100px;
    box-shadow: 0 0 0 25px rgba(255,255,255,.035),
                0 0 0 55px rgba(255,255,255,.025);
}

.hreg-brand-icon {
    width: 75px;
    height: 75px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 22px;
    background: rgba(255,255,255,.14);
    border: 1px solid rgba(255,255,255,.22);
    font-size: 32px;
    margin-bottom: 28px;
    box-shadow: 0 10px 30px rgba(0,0,0,.12);
}

.hreg-welcome h1 {
    font-size: clamp(30px,3vw,43px);
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 18px;
    color: #fff;
}

.hreg-welcome h1 span {
    color: #65e3d6;
}

.hreg-welcome p {
    color: rgba(255,255,255,.83);
    line-height: 1.8;
    font-size: 15px;
}

.hreg-benefits {
    margin-top: 30px;
    display: grid;
    gap: 19px;
}

.hreg-benefit {
    display: flex;
    align-items: center;
    gap: 13px;
    color: #fff;
    font-size: 14px;
}

.hreg-benefit i {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 12px;
    color: #72e9dc;
    background: rgba(255,255,255,.12);
}

.hreg-welcome-bottom {
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,.17);
    color: rgba(255,255,255,.72);
    font-size: 12px;
}

/* Form panel */
.hreg-form-card {
    background: rgba(255,255,255,.96);
    border: 1px solid rgba(8,127,140,.12);
    border-radius: 25px;
    padding: 38px;
    box-shadow: 0 20px 55px rgba(7,83,107,.12);
    animation: hregEnter .9s ease both;
}

.hreg-heading {
    text-align: center;
    margin-bottom: 30px;
}

.hreg-heading .small-tag {
    display: inline-block;
    color: var(--reg-ocean);
    background: #e7f7f6;
    padding: 7px 15px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.3px;
}

.hreg-heading h2 {
    color: var(--reg-navy);
    font-weight: 800;
    font-size: 29px;
    margin-top: 13px;
}

.hreg-heading p {
    color: #71848e;
    font-size: 14px;
    margin-bottom: 0;
}

.hreg-section {
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--reg-ocean);
    font-size: 14px;
    font-weight: 800;
    padding-bottom: 12px;
    margin: 24px 0 17px;
    border-bottom: 1px solid #e3eeee;
}

.hreg-section i {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e8f8f7;
    border-radius: 10px;
}

.hreg-form-card .form-label {
    font-size: 13px;
    color: #294b59;
    font-weight: 700;
    margin-bottom: 7px;
}

.hreg-form-card .form-control,
.hreg-form-card .form-select {
    border: 1px solid #dce9eb;
    border-radius: 11px;
    background: #fbfefe;
    padding: 12px 14px;
    font-size: 14px;
    color: #294b59;
    transition: .3s ease;
}

.hreg-form-card textarea.form-control {
    resize: vertical;
}

.hreg-form-card .form-control:focus,
.hreg-form-card .form-select:focus {
    border-color: var(--reg-ocean);
    background: #fff;
    box-shadow: 0 0 0 4px rgba(8,127,140,.10);
}

/* Password */
.hreg-password {
    position: relative;
}

.hreg-password .form-control {
    padding-right: 45px;
}

.hreg-eye {
    position: absolute;
    top: 50%;
    right: 14px;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #65828c;
    cursor: pointer;
}

/* Hospital image upload */
.hreg-upload-box {
    padding: 20px;
    border: 2px dashed #b9dfe0;
    border-radius: 15px;
    background: #f3fbfb;
    transition: .3s ease;
}

.hreg-upload-box:hover {
    border-color: var(--reg-ocean);
    background: #eaf8f8;
}

.hreg-upload-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
    border-radius: 13px;
    background: #dff3f3;
    color: var(--reg-ocean);
    font-size: 21px;
}

.hreg-upload-box .form-control {
    background: white;
}

.hreg-upload-note {
    display: block;
    margin-top: 9px;
    color: #71848e;
    font-size: 12px;
}

.hreg-preview-box {
    display: none;
    margin-top: 16px;
}

.hreg-preview-box img {
    width: 180px;
    height: 125px;
    object-fit: cover;
    border-radius: 12px;
    border: 2px solid #dce9eb;
    box-shadow: 0 5px 15px rgba(8,127,140,.12);
}

.hreg-info {
    background: #eaf8f8;
    border: 1px solid #d4eeee;
    border-left: 4px solid var(--reg-ocean);
    border-radius: 12px;
    padding: 15px;
    color: #315765;
    font-size: 13px;
    line-height: 1.7;
}

.hreg-submit {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 12px;
    color: white;
    font-weight: 800;
    font-size: 15px;
    background: linear-gradient(120deg,var(--reg-ocean),var(--reg-navy));
    box-shadow: 0 9px 22px rgba(8,127,140,.20);
    transition: .3s ease;
}

.hreg-submit:hover {
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 13px 28px rgba(8,127,140,.28);
}

.hreg-footer {
    color: #82949b;
    text-align: center;
    font-size: 12px;
    margin-top: 22px;
}

.hreg-footer a {
    color: var(--reg-ocean);
    text-decoration: none;
    font-weight: 700;
}

@keyframes hregEnter {
    from {opacity:0;transform:translateY(22px);}
    to {opacity:1;transform:translateY(0);}
}

/* Responsive */
@media(max-width:900px) {
    .hreg-welcome {
        padding: 30px;
    }

    .hreg-benefits {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .hreg-welcome-bottom {
        margin-top: 25px;
    }
}

@media(max-width:576px) {
    body {padding: 18px 10px;}

    .hreg-layout {
        margin-inline: 0;
    }

    .hreg-brand-bar {
        padding: 12px;
        margin-bottom: 16px;
        gap: 8px;
    }

    .hreg-brand-bar .brand-text small {
        display: none;
    }

    .hreg-brand-bar .btn {
        padding: 9px 12px;
        font-size: 14px;
    }

    .hreg-welcome,
    .hreg-form-card {
        padding: 25px 19px;
        border-radius: 19px;
    }

    .hreg-welcome h1 {font-size: 30px;}

    .hreg-benefits {
        grid-template-columns: 1fr;
    }

    .hreg-heading h2 {font-size: 25px;}
}
</style>
</head>

<body>

<div class="hreg-bg" aria-hidden="true">
    <div class="hreg-orb one"></div>
    <div class="hreg-orb two"></div>
    <div class="hreg-orb three"></div>
    <i class="fa-solid fa-syringe hreg-bg-icon i1"></i>
    <i class="fa-solid fa-shield-heart hreg-bg-icon i2"></i>
    <i class="fa-solid fa-hospital hreg-bg-icon i3"></i>
    <i class="fa-solid fa-heart-pulse hreg-bg-icon i4"></i>
</div>

<div class="hreg-container">
<header class="hreg-brand-bar">
    <?= logo() ?>
    <a class="btn out" href="<?= BASE ?>/login.php">
        <i class="fa-solid fa-right-to-bracket"></i>
        Account login
    </a>
</header>

<div class="row g-4 hreg-layout">

    <!-- LEFT INFORMATION PANEL -->
    <section class="hreg-welcome col-12 col-lg-5">

        <div class="hreg-brand-icon">
            <i class="fa-solid fa-hospital"></i>
        </div>

        <h1>Grow Your Hospital With <span>Better Healthcare.</span></h1>

        <p>
            Join our E-Vaccination Management System and become
            part of a connected healthcare network. Manage your
            hospital services through one platform.
        </p>

        <div class="hreg-benefits">

            <div class="hreg-benefit">
                <i class="fa-solid fa-user-doctor"></i>
                <span>Manage hospital doctors</span>
            </div>

            <div class="hreg-benefit">
                <i class="fa-solid fa-syringe"></i>
                <span>Manage vaccine availability</span>
            </div>

            <div class="hreg-benefit">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Organize vaccination services</span>
            </div>

            <div class="hreg-benefit">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Secure hospital account access</span>
            </div>

        </div>

        <div class="hreg-welcome-bottom">
            <i class="fa-solid fa-heart-pulse me-2"></i>
            E-Vaccination Management System
        </div>

    </section>

    <!-- RIGHT REGISTRATION FORM -->
    <section class="hreg-form-card col-12 col-lg-7">

        <div class="hreg-heading">
            <span class="small-tag">PARTNER WITH US</span>
            <h2>Hospital Registration</h2>
            <p>Complete the form to submit your hospital request.</p>
        </div>

        <form action="hospital_save.php"
              method="POST"
              enctype="multipart/form-data">
            <?= csrf() ?>

            <h6 class="hreg-section">
                <i class="fa-solid fa-hospital-user"></i>
                Hospital Information
            </h6>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Hospital Name *</label>
                    <input type="text" name="hospital_name"
                           class="form-control" maxlength="150"
                           placeholder="Enter hospital name" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Hospital Email *</label>
                    <input type="email" name="email"
                           class="form-control" maxlength="150"
                           placeholder="hospital@example.com" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Contact Number *</label>
                    <input type="text" name="phone"
                           class="form-control"
                           placeholder="03XXXXXXXXX"
                           maxlength="11" minlength="11"
                           pattern="[0-9]{11}"
                           oninput="this.value=this.value.replace(/\D/g,'').substring(0,11);"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">City *</label>
                    <input type="text" name="city"
                           class="form-control" maxlength="100"
                           placeholder="Enter city" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Hospital Address *</label>
                    <textarea name="address" class="form-control"
                              rows="3" placeholder="Enter complete address"
                              required></textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Hospital Type *</label>
                    <select name="hospital_type" class="form-select" required>
                        <option value="">Select Hospital Type</option>
                        <option value="Government">Government</option>
                        <option value="Private">Private</option>
                        <option value="Clinic">Clinic</option>
                        <option value="Children Hospital">Children Hospital</option>
                    </select>
                </div>

                <!-- NEW HOSPITAL IMAGE UPLOAD -->
                <div class="col-12">

                    <label class="form-label">
                        <i class="fa-solid fa-image me-1" style="color:#087f8c;"></i>
                        Hospital Picture / Logo
                    </label>

                    <div class="hreg-upload-box">

                        <div class="hreg-upload-icon">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                        </div>

                        <label for="hospital_image" class="form-label">
                            Upload Hospital Image
                        </label>

                        <input
                            type="file"
                            name="hospital_image"
                            id="hospital_image"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        >

                        <span class="hreg-upload-note">
                            JPG, JPEG, PNG or WEBP. Maximum size: 3 MB.
                            This image will be displayed on your hospital profile.
                        </span>

                        <div class="hreg-preview-box" id="hospitalPreviewBox">

                            <p class="form-label mb-2">Image Preview</p>

                            <img
                                src=""
                                id="hospitalPreview"
                                alt="Hospital image preview"
                            >

                        </div>

                    </div>

                </div>

            </div>

            <h6 class="hreg-section">
                <i class="fa-solid fa-user-shield"></i>
                Administrator Information
            </h6>

            <div class="row g-3">

                <div class="col-12">
                    <label class="form-label">Hospital Administrator Name *</label>
                    <input type="text" name="admin_name"
                           class="form-control" maxlength="150"
                           placeholder="Enter administrator name" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Password *</label>
                    <div class="hreg-password">
                        <input type="password" id="password"
                               name="password" class="form-control"
                               minlength="8" autocomplete="new-password"
                               placeholder="Minimum 8 characters" required>

                        <button type="button" class="hreg-eye"
                                onclick="togglePassword('password','eye1')">
                            <i class="fa-solid fa-eye" id="eye1"></i>
                        </button>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Confirm Password *</label>
                    <div class="hreg-password">
                        <input type="password" id="confirm_password"
                               name="confirm_password" class="form-control"
                               minlength="8" autocomplete="new-password"
                               placeholder="Confirm your password" required>

                        <button type="button" class="hreg-eye"
                                onclick="togglePassword('confirm_password','eye2')">
                            <i class="fa-solid fa-eye" id="eye2"></i>
                        </button>
                    </div>
                </div>

            </div>

            <div class="hreg-info mt-4">
                <i class="fa-solid fa-circle-info me-2"></i>
                Your hospital registration will remain pending until
                administrator approval. After approval, you can manage
                your hospital's vaccines and doctors separately.
            </div>

            <div class="mt-4">
                <button type="submit" class="hreg-submit">
                    <i class="fa-solid fa-paper-plane me-2"></i>
                    Submit Hospital Registration
                </button>
            </div>

        </form>

        <div class="hreg-footer">
            <i class="fa-solid fa-shield-halved me-1"></i>
            Secure Hospital Registration
            <br><br>
            Already have an account?
            <a href="login.php">Login Here</a>
        </div>

    </section>

</div>
</div>

<script>
function togglePassword(inputId, eyeId) {
    const input = document.getElementById(inputId);
    const eye = document.getElementById(eyeId);

    if (input.type === 'password') {
        input.type = 'text';
        eye.classList.remove('fa-eye');
        eye.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        eye.classList.remove('fa-eye-slash');
        eye.classList.add('fa-eye');
    }
}

/* Hospital image preview and validation */
const hospitalImageInput = document.getElementById('hospital_image');

hospitalImageInput.addEventListener('change', function() {

    const file = this.files[0];
    const previewBox = document.getElementById('hospitalPreviewBox');
    const preview = document.getElementById('hospitalPreview');

    if (!file) {
        previewBox.style.display = 'none';
        preview.removeAttribute('src');
        return;
    }

    const allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    if (!allowedTypes.includes(file.type)) {
        alert('Please select a JPG, PNG or WEBP image.');
        this.value = '';
        previewBox.style.display = 'none';
        return;
    }

    if (file.size > 3 * 1024 * 1024) {
        alert('Image size must be less than 3 MB.');
        this.value = '';
        previewBox.style.display = 'none';
        return;
    }

    const imageURL = URL.createObjectURL(file);

    preview.onload = function() {
        URL.revokeObjectURL(imageURL);
    };

    preview.src = imageURL;
    previewBox.style.display = 'block';

});
</script>

</body>
</html>
