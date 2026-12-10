<?php
// Shared page layout: navbar + sidebar (admin = dark, patient = light).

function logo() {
    return '
    <a class="logo" href="' . BASE . '/index.php">
        <span class="brand-icon">
            <img src="' . BASE . '/assets/images/evaccine-logo.svg" alt="">
        </span>
        <span class="brand-text">
            <strong>e<span>Vaccine</span></strong>
            <small>SMART VACCINATION MANAGEMENT</small>
        </span>
    </a>';
}


function navbar($a = '') {
    $r = $_SESSION['role'] ?? '';

    if ($r === 'admin') {
        $items = [];
    } elseif ($r === 'hospital') {
        $items = [
            ['Home', '/hospital/dashboard.php'],
            ['Hospitals', '/hospitals.php'],
        ];
    } else {
        $items = [
            ['Home', '/index.php'],
            ['Vaccines', '/vaccines.php'],
            ['Hospitals', '/hospitals.php'],
            ['About Us', '/about.php'],
            // Contact Us is inside the About Us dropdown.
            ['Sitemap', '/sitemap.php'],
        ];
    }

    

    if ($r === 'patient') {
        $items[] = ['My Appointments', '/patient/appointments.php'];
    }

    echo '<header class="nav premium-navbar">';

    echo logo();

    echo '
   

    <nav class="premium-nav-links">
    ';

    foreach ($items as [$t, $u]) {

        // About Us dropdown with Contact Us inside
        if ($t === 'About Us') {
            echo '
            <details class="nav-dropdown about-nav-dropdown">
                <summary class="nav-drop-btn">
                    About Us
                    <i class="fa-solid fa-chevron-down drop-arrow"></i>
                </summary>

                <div class="nav-drop-menu">
                    <a href="' . BASE . '/about.php">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>
                            <strong>About Us</strong>
                            <small>Learn more about eVaccine</small>
                        </span>
                    </a>

                    <a href="' . BASE . '/contactus.php">
                        <i class="fa-solid fa-envelope"></i>
                        <span>
                            <strong>Contact Us</strong>
                            <small>Get in touch with us</small>
                        </span>
                    </a>
                </div>
            </details>';
        } else {
            echo '<a class="' . ($a === $t ? 'on' : '') . '"
            href="' . BASE . $u . '">' . e($t) . '</a>';
        }
    }

    // Register and Login dropdowns for visitors
    if (!$r) {

        echo '
        <details class="nav-dropdown">
            <summary class="nav-drop-btn">
                <i class="fa-solid fa-user-plus"></i>
                Register
                <i class="fa-solid fa-chevron-down drop-arrow"></i>
            </summary>

            <div class="nav-drop-menu">
                <a href="' . BASE . '/register.php">
                    <i class="fa-solid fa-user"></i>
                    <span>
                        <strong>Patient Registration</strong>
                        <small>Create your patient account</small>
                    </span>
                </a>

                <a href="' . BASE . '/hospital_register.php">
                    <i class="fa-solid fa-hospital"></i>
                    <span>
                        <strong>Hospital Registration</strong>
                        <small>Register your hospital</small>
                    </span>
                </a>
            </div>
        </details>

        <details class="nav-dropdown">
            <summary class="nav-drop-btn login-nav-btn">
                <i class="fa-solid fa-right-to-bracket"></i>
                Login
                <i class="fa-solid fa-chevron-down drop-arrow"></i>
            </summary>

            <div class="nav-drop-menu">
                <a href="' . BASE . '/login.php">
                    <i class="fa-solid fa-user"></i>
                    <span>
                        <strong>Patient Login</strong>
                        <small>Login to your patient account</small>
                    </span>
                </a>

                <a href="' . BASE . '/login.php">
                    <i class="fa-solid fa-user-shield"></i>
                    <span>
                        <strong>Admin Login</strong>
                        <small>Login to admin dashboard</small>
                    </span>
                </a>

                <a href="' . BASE . '/login.php">
                    <i class="fa-solid fa-hospital-user"></i>
                    <span>
                        <strong>Hospital Login</strong>
                        <small>Login to hospital panel</small>
                    </span>
                </a>
            </div>
        </details>
        ';
    }

    // Logged-in user options
    if ($r) {
        echo '
        <a class="nav-user-link" href="' . BASE . '/' . $r . '/dashboard.php">
            <i class="fa-solid fa-circle-user"></i>
            ' . e($_SESSION['name'] ?? 'My Account') . '
        </a>

        <a class="nav-logout" href="' . BASE . '/logout.php">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
        </a>';
    }

    echo '</nav></header>';
}


function page_open($title, $role = '', $active = '') {

    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">

        <title>' . e($title) . ' | Vaccination Management System</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
            <link rel="icon" type="image/svg+xml" href="' . BASE . '/assets/favicon.svg">
            <link rel="stylesheet" href="' . BASE . '/assets/style.css?v=19">

        <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    </head>
    <body' . ($role === 'patient' ? ' class="patient-body"' : '') . '>';

    
    
    echo '
<div class="ev-medical-bg" aria-hidden="true">
    <div class="ev-medical-orbit"></div>
    <span class="ev-float-icon ev-icon-one"><i class="fa-solid fa-syringe"></i></span>
    <span class="ev-float-icon ev-icon-two"><i class="fa-solid fa-shield-heart"></i></span>
    <span class="ev-float-icon ev-icon-three"><i class="fa-solid fa-capsules"></i></span>
    <span class="ev-float-icon ev-icon-four"><i class="fa-solid fa-virus"></i></span>
    <span class="ev-float-icon ev-icon-five"><i class="fa-solid fa-kit-medical"></i></span>
    <span class="ev-float-icon ev-icon-six"><i class="fa-solid fa-prescription-bottle-medical"></i></span>
    <span class="ev-float-icon ev-icon-seven"><i class="fa-solid fa-heart-pulse"></i></span>
    <span class="ev-float-icon ev-icon-eight"><i class="fa-solid fa-dna"></i></span>
</div>';

navbar($active);

    if ($role) {

        if ($role === 'admin') {
            $m = [
                ['Dashboard','dashboard'],
                ['Manage Patients','patients'],
                ['All Children','children'],
                ['Manage Hospitals','hospitals'],
                ['Manage Vaccines','vaccines'],
                ['Appointments','appointments'],
                ['Vaccination Records','records'],
                ['Reports','reports']
            ];
        } elseif ($role === 'hospital') {
            $m = [
                ['Hospital Dashboard','dashboard']
            ];
        } else {
            $m = [
                ['My Dashboard','dashboard'],
                ['Family Details','family'],
                ['My Children','children'],
                ['Book Appointment','book'],
                ['My Appointments','appointments'],
                ['Vaccination History','history'],
                ['My Profile','profile']
            ];
        }

        echo '<div class="row g-0 shell ' . ($role === 'patient' ? 'patient-shell' : '') . '">
        <aside class="col-12 col-lg-3 col-xl-2 side ' . ($role === 'admin' || $role === 'hospital' ? 'dark' : 'light') . '">';

        $patientIcons = [
            'My Dashboard'=>'fa-house',
            'Family Details'=>'fa-people-roof',
            'My Children'=>'fa-child',
            'Book Appointment'=>'fa-calendar-check',
            'My Appointments'=>'fa-calendar-days',
            'Vaccination History'=>'fa-shield-heart',
            'My Profile'=>'fa-user',
            'Hospital Dashboard'=>'fa-hospital'
        ];

        foreach ($m as [$t, $f]) {

            $ico = $role === 'patient'
                ? '<i class="fa-solid ' . ($patientIcons[$t] ?? 'fa-circle') . '"></i>'
                : '';

            echo '<a class="' . ($active === $t ? 'on' : '') . '"
            href="' . BASE . '/' . $role . '/' . $f . '.php">'
            . $ico . '<span>' . $t . '</span></a>';
        }

        echo '<a href="' . BASE . '/logout.php">Logout</a>
        </aside>
        <main class="col-12 col-lg-9 col-xl-10">';

    } else {

        echo '<div class="wrap">';
    }

    if (!empty($_SESSION['flash'])) {
        echo '<div class="msg">' . e($_SESSION['flash']) . '</div>';
        unset($_SESSION['flash']);
    }
}
if (!function_exists('page_close')) {
   
if (!function_exists('page_close')) {
    function page_close($role = '') {

        if ($role) {
            echo '</main></div>';
        } else {
            echo '</div>';
        }

        ?>

        <!-- PREMIUM WEBSITE FOOTER -->
        <footer class="ev-site-footer">

            <div class="ev-footer-main">

                <div class="ev-footer-brand">

                    <a href="<?= BASE ?>/index.php" class="ev-footer-logo">
                        <span class="ev-footer-logo-icon">
                            <img src="<?= BASE ?>/assets/images/evaccine-logo.svg" alt="">
                        </span>

                        <span>
                            <strong>eVaccine</strong>
                            <small>SMART HEALTHCARE SOLUTIONS</small>
                        </span>
                    </a>

                    <p>
                        Making healthcare smarter, safer and more accessible.
                        Your trusted platform for vaccination management,
                        hospital services and appointment booking.
                    </p>

                    <div class="ev-footer-social">
                        <a href="<?= BASE ?>/index.php" aria-label="Home">
                            <i class="fa-solid fa-house"></i>
                        </a>
                        <a href="mailto:admin@vms.com" aria-label="Email">
                            <i class="fa-solid fa-envelope"></i>
                        </a>
                        <a href="<?= BASE ?>/contactus.php" aria-label="Contact">
                            <i class="fa-solid fa-headset"></i>
                        </a>
                    </div>

                </div>


                <div class="ev-footer-links">

                    <h3>Quick Links</h3>

                    <a href="<?= BASE ?>/index.php">Home</a>
                    <a href="<?= BASE ?>/about.php">About Us</a>
                    <a href="<?= BASE ?>/vaccines.php">Our Vaccines</a>
                    <a href="<?= BASE ?>/hospitals.php">Find Hospitals</a>
                    <a href="<?= BASE ?>/contactus.php">Contact Us</a>
                    <a href="<?= BASE ?>/sitemap.php">Sitemap</a>

                </div>


                <div class="ev-footer-links">

                    <h3>Our Services</h3>

                    <a href="<?= BASE ?>/login.php">Patient Login</a>
                    <a href="<?= BASE ?>/register.php">Patient Registration</a>
                    <a href="<?= BASE ?>/patient/book.php">Book Appointment</a>
                    <a href="<?= BASE ?>/hospital_register.php">Hospital Registration</a>

                </div>


                <div class="ev-footer-contact">

                    <h3>Get In Touch</h3>

                    <div class="ev-footer-contact-item">
                        <span><i class="fa-solid fa-envelope"></i></span>
                        <div>
                            <small>Email Address</small>
                            <a href="mailto:admin@vms.com">
                                admin@vms.com
                            </a>
                        </div>
                    </div>

                    <div class="ev-footer-contact-item">
                        <span><i class="fa-solid fa-globe"></i></span>
                        <div>
                            <small>Website</small>
                            <a href="<?= BASE ?>/index.php">
                                eVaccine Platform
                            </a>
                        </div>
                    </div>

                    <div class="ev-footer-contact-item">
                        <span><i class="fa-solid fa-heart-pulse"></i></span>
                        <div>
                            <small>Our Mission</small>
                            <p>Healthy People, Safer Future</p>
                        </div>
                    </div>

                </div>

            </div>


            <div class="ev-footer-bottom">

                <p>
                    © <?= date('Y') ?> <strong>eVaccine</strong>.
                    All Rights Reserved.
                </p>

                <div>
                    Designed for Better Healthcare
                    <i class="fa-solid fa-heart"></i>
                </div>

            </div>

        </footer>


        <script>
            document.querySelectorAll("form").forEach(function(form) {
                form.addEventListener("submit", function() {
                    // Normal form submission
                });
            });
        </script>

        </body>
        </html>

        <?php
    }
}

}