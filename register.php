
<?php
require 'config.php';

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {

    $n = trim($_POST['name'] ?? '');
    $m = trim($_POST['email'] ?? '');
    $p = trim($_POST['phone'] ?? '');
    $pw = $_POST['password'] ?? '';

    if (
        $n === '' ||
        !filter_var($m, FILTER_VALIDATE_EMAIL) ||
        strlen($pw) < 6
    ) {
        $err = 'Enter a name, a valid email and a password of 6+ characters.';
    } else {

        $c = $pdo->prepare('SELECT id FROM users WHERE email=?');
        $c->execute([$m]);

        if ($c->fetch()) {

            $err = 'This email is already registered.';

        } else {

            $stmt = $pdo->prepare(
                "INSERT INTO users(name,email,phone,password,role)
                 VALUES(?,?,?,?, 'patient')"
            );

            $stmt->execute([
                $n,
                $m,
                $p,
                password_hash($pw, PASSWORD_DEFAULT)
            ]);

            flash('Account created. Please log in.');
            header('Location: login.php');
            exit;
        }
    }
}

page_open('Register', '', 'Register');
?>

<style>
/* PATIENT REGISTRATION DESIGN */

.ev-register-page {
    position: relative;
    z-index: 1;
    max-width: 1050px;
    margin: 35px auto;
    padding: 0 15px;
}

.ev-register-layout {
    border-radius: 25px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 20px 55px rgba(7,83,107,.15);
    animation: evRegisterEnter .8s ease both;
}

.ev-register-info {
    position: relative;
    overflow: hidden;
    padding: 45px 35px;
    color: #fff;
    background: linear-gradient(145deg,#092f49,#07536b 60%,#087f8c);
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.ev-register-info::before {
    content: "";
    position: absolute;
    width: 270px;
    height: 270px;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 50%;
    right: -120px;
    top: -100px;
    box-shadow: 0 0 0 25px rgba(255,255,255,.035),
                0 0 0 55px rgba(255,255,255,.025);
}

.ev-register-symbol {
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
}

.ev-register-info h2 {
    color: #fff;
    font-size: 36px;
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 18px;
}

.ev-register-info h2 span {
    color: #69e3d8;
}

.ev-register-info > p {
    color: rgba(255,255,255,.84);
    font-size: 14px;
    line-height: 1.8;
}

.ev-register-features {
    display: grid;
    gap: 19px;
    margin-top: 30px;
}

.ev-register-feature {
    display: flex;
    align-items: center;
    gap: 13px;
    color: #fff;
    font-size: 14px;
}

.ev-register-feature i {
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    color: #70e6db;
    background: rgba(255,255,255,.13);
}

.ev-register-info-footer {
    border-top: 1px solid rgba(255,255,255,.17);
    padding-top: 20px;
    margin-top: 40px;
    color: rgba(255,255,255,.72);
    font-size: 12px;
}

.ev-register-form {
    padding: 45px 40px;
    background: rgba(255,255,255,.98);
}

.ev-register-heading {
    text-align: center;
    margin-bottom: 30px;
}

.ev-register-heading span {
    display: inline-block;
    color: #087f8c;
    background: #e8f8f7;
    border-radius: 30px;
    padding: 7px 15px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.3px;
}

.ev-register-heading h2 {
    color: #092f49;
    font-size: 29px;
    font-weight: 800;
    margin-top: 14px;
}

.ev-register-heading p {
    color: #71848e;
    font-size: 14px;
}

.ev-register-form label {
    display: block;
    color: #294b59;
    font-size: 13px;
    font-weight: 700;
    margin: 16px 0 7px;
}

.ev-register-form input {
    width: 100%;
    box-sizing: border-box;
    padding: 13px 14px;
    border-radius: 11px;
    border: 1px solid #dce9eb;
    background: #fbfefe;
    color: #294b59;
    font-size: 14px;
    outline: none;
    transition: .3s ease;
}

.ev-register-form input:focus {
    border-color: #087f8c;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(8,127,140,.10);
}

.ev-register-form input::placeholder {
    color: #9aabb2;
}

.ev-register-password {
    position: relative;
}

.ev-register-password input {
    padding-right: 48px;
}

.ev-register-eye {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    color: #63808a;
    cursor: pointer;
    padding: 5px;
    font-size: 16px;
}

.ev-register-submit {
    width: 100%;
    border: none;
    border-radius: 12px;
    margin-top: 27px;
    padding: 15px;
    color: #fff;
    background: linear-gradient(120deg,#087f8c,#092f49);
    font-size: 15px;
    font-weight: 800;
    transition: .3s ease;
    box-shadow: 0 9px 22px rgba(8,127,140,.20);
}

.ev-register-submit:hover {
    transform: translateY(-3px);
    box-shadow: 0 13px 28px rgba(8,127,140,.28);
}

.ev-register-error {
    padding: 13px 15px;
    border-radius: 11px;
    background: #fff0f0;
    border: 1px solid #ffd6d6;
    color: #b42318;
    font-size: 13px;
    margin-bottom: 15px;
}

.ev-register-login {
    text-align: center;
    margin-top: 24px;
    color: #71848e;
    font-size: 13px;
}

.ev-register-login a {
    color: #087f8c;
    font-weight: 800;
    text-decoration: none;
}

.ev-register-login a:hover {
    text-decoration: underline;
}

.ev-register-security {
    text-align: center;
    color: #91a0a6;
    font-size: 11px;
    margin-top: 20px;
}

@keyframes evRegisterEnter {
    from {
        opacity: 0;
        transform: translateY(25px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media(max-width:800px) {
    .ev-register-info {
        padding: 35px 30px;
    }

    .ev-register-info-footer {
        margin-top: 25px;
    }
}

@media(max-width:576px) {
    .ev-register-page {
        margin: 15px auto;
        padding: 0 5px;
    }

    .ev-register-info,
    .ev-register-form {
        padding: 28px 20px;
    }

    .ev-register-info h2 {
        font-size: 30px;
    }

    .ev-register-heading h2 {
        font-size: 25px;
    }
}
</style>

<div class="ev-register-page">

    <div class="ev-register-layout row g-0">

        <!-- LEFT INFORMATION PANEL -->
        <section class="ev-register-info col-12 col-lg-5">

            <div class="ev-register-symbol">
                <i class="fa-solid fa-shield-heart"></i>
            </div>

            <h2>
                Your Health,
                <span>Our Priority.</span>
            </h2>

            <p>
                Create your patient account and take a step
                towards safer and smarter vaccination management.
                Your healthcare journey starts here.
            </p>

            <div class="ev-register-features">

                <div class="ev-register-feature">
                    <i class="fa-solid fa-calendar-check"></i>
                    <span>Book vaccination appointments easily</span>
                </div>

                <div class="ev-register-feature">
                    <i class="fa-solid fa-hospital"></i>
                    <span>Find nearby vaccination hospitals</span>
                </div>

                <div class="ev-register-feature">
                    <i class="fa-solid fa-file-medical"></i>
                    <span>Manage your vaccination records</span>
                </div>

                <div class="ev-register-feature">
                    <i class="fa-solid fa-lock"></i>
                    <span>Secure patient account</span>
                </div>

            </div>

            <div class="ev-register-info-footer">
                <i class="fa-solid fa-heart-pulse me-2"></i>
                E-Vaccination Management System
            </div>

        </section>

        <!-- RIGHT REGISTRATION FORM -->
        <section class="ev-register-form col-12 col-lg-7">

            <div class="ev-register-heading">

                <span>JOIN OUR HEALTHCARE COMMUNITY</span>

                <h2>Create Account</h2>

                <p>Register as a patient to get started.</p>

            </div>

            <?php if ($err): ?>
                <div class="ev-register-error">
                    <i class="fa-solid fa-circle-exclamation me-2"></i>
                    <?= e($err) ?>
                </div>
            <?php endif; ?>

            <form method="post">

                <?= csrf() ?>

                <label>Full Name</label>

                <input
                    type="text"
                    name="name"
                    required
                    value="<?= e($_POST['name'] ?? '') ?>"
                    placeholder="Enter your full name"
                >

                <label>Email Address</label>

                <input
                    type="email"
                    name="email"
                    required
                    value="<?= e($_POST['email'] ?? '') ?>"
                    placeholder="Enter your email address"
                >

                <label>Phone Number</label>

                <input
                    type="text"
                    maxlength="15" 
                    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,15)"
                    name="phone"
                    value="<?= e($_POST['phone'] ?? '') ?>"
                    placeholder="Enter your phone number"
                >

                <label>Password</label>

                <div class="ev-register-password">

                    <input
                        type="password"
                        name="password"
                        id="registerPassword"
                        required
                        minlength="6"
                        placeholder="Minimum 6 characters"
                    >

                    <button
                        type="button"
                        class="ev-register-eye"
                        id="eyeButton"
                        onclick="toggleRegisterPassword()"
                        aria-label="Show password"
                    >
                        <i class="fa-solid fa-eye"></i>
                    </button>

                </div>

                <button type="submit" class="ev-register-submit">
                    <i class="fa-solid fa-user-plus me-2"></i>
                    Create Patient Account
                </button>

            </form>

            <div class="ev-register-login">
                Already have an account?
                <a href="login.php">Login Here</a>
            </div>

            <div class="ev-register-security">
                <i class="fa-solid fa-shield-halved me-1"></i>
                Secure Patient Registration
            </div>

        </section>

    </div>

</div>

<script>
function toggleRegisterPassword() {

    const password = document.getElementById('registerPassword');
    const button = document.getElementById('eyeButton');
    const icon = button.querySelector('i');

    if (password.type === 'password') {
        password.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
        button.setAttribute('aria-label', 'Hide password');
    } else {
        password.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
        button.setAttribute('aria-label', 'Show password');
    }
}
</script>

<?php page_close(); ?>
