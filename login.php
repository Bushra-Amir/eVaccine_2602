
<?php
require 'config.php';

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    $allowed_roles = ['admin', 'hospital', 'patient'];

    if (!in_array($role, $allowed_roles, true)) {

        $err = 'Please select a valid account type.';

    } elseif ($email === '' || $password === '') {

        $err = 'Please enter email and password.';

    } else {

        try {

            $stmt = $pdo->prepare(
                "SELECT * FROM users
                 WHERE email = ? AND role = ?
                 LIMIT 1"
            );

            $stmt->execute([$email, $role]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {

                $err = 'Account not found. Check email and account type.';

            } elseif (!password_verify($password, $user['password'])) {

                $err = 'Email found, but password does not match.';

            } else {

                session_regenerate_id(true);

                $_SESSION['uid'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                header(
                    'Location: ' . rtrim(BASE, '/') .
                    '/' . $user['role'] . '/dashboard.php'
                );

                exit;
            }

        } catch (PDOException $e) {

            $err = 'Database error. Please check your configuration.';

        }
    }
}

page_open('Login', '', 'Login');
?>

<section class="ev-login-page">

    <!-- Animated background decoration -->
    <div class="ev-login-decoration" aria-hidden="true">

        <span class="ev-login-orb orb-one"></span>
        <span class="ev-login-orb orb-two"></span>
        <span class="ev-login-orb orb-three"></span>

        <span class="ev-login-icon login-icon-one">
            <i class="fa-solid fa-syringe"></i>
        </span>

        <span class="ev-login-icon login-icon-two">
            <i class="fa-solid fa-shield-heart"></i>
        </span>

        <span class="ev-login-icon login-icon-three">
            <i class="fa-solid fa-heart-pulse"></i>
        </span>

        <span class="ev-login-icon login-icon-four">
            <i class="fa-solid fa-kit-medical"></i>
        </span>

        <span class="ev-login-icon login-icon-five">
            <i class="fa-solid fa-capsules"></i>
        </span>

        <span class="ev-login-icon login-icon-six">
            <i class="fa-solid fa-dna"></i>
        </span>

    </div>

    <div class="ev-login-layout row g-4">

        <!-- Left medical visual section -->
        <div class="ev-login-welcome col-12 col-lg-7">

            <span class="ev-login-tag">
                <i class="fa-solid fa-shield-heart"></i>
                WELCOME TO eVACCINE
            </span>

            <h1>
                Your Health.<br>
                Our <span>Priority.</span>
            </h1>

            <p>
                Access your vaccination management portal.
                Manage appointments, explore healthcare services
                and keep your family's vaccination journey organized.
            </p>

            <div class="ev-login-benefits">

                <div>
                    <i class="fa-solid fa-circle-check"></i>
                    Secure Account Access
                </div>

                <div>
                    <i class="fa-solid fa-circle-check"></i>
                    Easy Appointment Management
                </div>

                <div>
                    <i class="fa-solid fa-circle-check"></i>
                    Organized Vaccination Records
                </div>

            </div>

            <div class="ev-login-picture">
                <img
                    src="https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=900&q=85"
                    alt="Healthcare professional caring for a child"
                >

                <div class="ev-picture-caption">
                    <i class="fa-solid fa-heart-pulse"></i>
                    Protecting Lives, Building a Healthier Future
                </div>
            </div>

        </div>

        <!-- Login form -->
        <div class="col-12 col-lg-5">
        <div class="ev-login-card">

            <div class="ev-login-logo">
                <i class="fa-solid fa-shield-heart"></i>
            </div>

            <span class="ev-login-small-heading">ACCOUNT ACCESS</span>

            <h2>Login to Your Account</h2>

            <p class="ev-login-subtitle">
                Enter your details to continue
            </p>

            <?php if ($err): ?>
                <div class="ev-login-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <?= e($err) ?>
                </div>
            <?php endif; ?>

            <form method="post">

                <?= csrf() ?>

                <label for="loginRole">Login As</label>

                <div class="ev-login-input">
                    <i class="fa-solid fa-user-shield"></i>

                    <select name="role" id="loginRole" required>
                        <option value="">Select Account Type</option>
                        <option value="admin">Admin</option>
                        <option value="hospital">Hospital Admin</option>
                        <option value="patient">Patient</option>
                    </select>
                </div>

                <label for="loginEmail">Email Address</label>

                <div class="ev-login-input">
                    <i class="fa-solid fa-envelope"></i>

                    <input
                        type="email"
                        name="email"
                        id="loginEmail"
                        placeholder="Enter your email"
                        required
                    >
                </div>

                <label for="loginPassword">Password</label>

                <div class="ev-login-input password-box">
                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        name="password"
                        id="loginPassword"
                        placeholder="Enter your password"
                        required
                    >

                    <button
                        type="button"
                        class="eye-btn"
                        onclick="togglePassword()"
                        aria-label="Show password"
                        id="eyeButton"
                    >
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>

                <button type="submit" class="ev-login-submit">
                    Login to Account
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

                <div class="ev-login-register">
                    Don't have an account?
                    <a href="<?= BASE ?>/register.php">
                        Create Patient Account
                    </a>
                </div>

            </form>

            <div class="ev-login-secure">
                <i class="fa-solid fa-lock"></i>
                Your account access is protected
            </div>
            </div>

        </div>

    </div>

</section>

<script>
function togglePassword() {

    const password = document.getElementById('loginPassword');
    const button = document.getElementById('eyeButton');

    if (password.type === 'password') {

        password.type = 'text';
        button.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
        button.setAttribute('aria-label', 'Hide password');

    } else {

        password.type = 'password';
        button.innerHTML = '<i class="fa-solid fa-eye"></i>';
        button.setAttribute('aria-label', 'Show password');

    }
}
</script>

<?php page_close(); ?>
