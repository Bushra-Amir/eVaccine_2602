
<?php
require 'config.php';
page_open('Sitemap');
?>

<style>
/* SITEMAP MAIN SECTION */
.ev-sitemap {
    padding: 35px 0 50px;
}

/* HEADER */
.ev-sitemap-header {
    position: relative;
    overflow: hidden;
    padding: 38px;
    margin-bottom: 32px;
    border-radius: 22px;
    background: linear-gradient(120deg, #063b50, #07536b, #087f8c);
    color: #ffffff;
    box-shadow: 0 12px 30px rgba(5, 55, 75, .18);
}

.ev-sitemap-header::after {
    content: "";
    position: absolute;
    width: 220px;
    height: 220px;
    right: -65px;
    top: -90px;
    border-radius: 50%;
    background: rgba(255,255,255,.08);
}

.ev-sitemap-header .eyebrow {
    color: #8ce5df;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.ev-sitemap-header h1 {
    color: #ffffff;
    font-size: clamp(28px, 4vw, 38px);
    font-weight: 800;
    margin-bottom: 12px;
}

.ev-sitemap-header p:last-child {
    color: #e1f5f5;
    margin: 0;
    font-size: 15px;
}

/* SITEMAP CARDS */
.ev-sitemap-card {
    height: 100%;
    padding: 27px;
    border: 1px solid #d3e9ed;
    border-radius: 18px;
    background: linear-gradient(145deg, #ffffff, #f0f9fa);
    box-shadow: 0 7px 22px rgba(5, 55, 75, .08);
    transition: all .3s ease;
}

.ev-sitemap-card:hover {
    transform: translateY(-7px);
    border-color: #087f8c;
    box-shadow: 0 14px 30px rgba(5, 55, 75, .20),
                0 0 12px rgba(8, 127, 140, .16);
}

.ev-sitemap-card h2 {
    display: flex;
    align-items: center;
    gap: 11px;
    color: #063f55;
    font-size: 21px;
    font-weight: 750;
    padding-bottom: 17px;
    margin-bottom: 19px;
    border-bottom: 2px solid #d7ecee;
}

.ev-sitemap-card h2 i {
    width: 42px;
    height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    background: linear-gradient(135deg, #07536b, #087f8c);
    border-radius: 12px;
    font-size: 20px;
}

/* LINKS */
.ev-sitemap-card ul {
    padding: 0;
    margin: 0;
}

.ev-sitemap-card li {
    list-style: none;
}

.ev-sitemap-card li a {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 11px 12px;
    border-radius: 10px;
    color: #07536b;
    background: transparent;
    font-size: 15px;
    font-weight: 600;
    text-decoration: none;
    transition: all .25s ease;
}

.ev-sitemap-card li a i {
    color: #087f8c;
    font-size: 17px;
    transition: all .25s ease;
}

.ev-sitemap-card li a:hover {
    color: #ffffff;
    background: linear-gradient(100deg, #063b50, #07536b);
    padding-left: 18px;
    box-shadow: 0 5px 14px rgba(5, 55, 75, .25);
}

.ev-sitemap-card li a:hover i {
    color: #8ce5df;
}

/* RESPONSIVE */
@media (max-width: 576px) {
    .ev-sitemap {
        padding-top: 20px;
    }

    .ev-sitemap-header {
        padding: 27px 22px;
        border-radius: 16px;
    }

    .ev-sitemap-card {
        padding: 22px;
    }
}
</style>

<section class="ev-sitemap">

    <header class="ev-sitemap-header">
        <p class="eyebrow">Explore eVaccine</p>
        <h1>Website Sitemap</h1>
        <p>Browse the main pages and services available on eVaccine.</p>
    </header>

    <div class="row g-4">

        <!-- EXPLORE CARD -->
        <div class="col-12 col-md-6 col-xl-4">
            <section class="ev-sitemap-card">
                <h2>
                    <i class="bi bi-compass"></i>
                    Explore
                </h2>

                <ul>
                    <li><a href="<?= BASE ?>/index.php"><i class="bi bi-house-door"></i>Home</a></li>
                    <li><a href="<?= BASE ?>/about.php"><i class="bi bi-info-circle"></i>About Us</a></li>
                    <li><a href="<?= BASE ?>/vaccines.php"><i class="bi bi-shield-plus"></i>Vaccines</a></li>
                    <li><a href="<?= BASE ?>/hospitals.php"><i class="bi bi-hospital"></i>Find Hospitals</a></li>
                    <li><a href="<?= BASE ?>/contactus.php"><i class="bi bi-envelope"></i>Contact Us</a></li>
                </ul>
            </section>
        </div>

        <!-- SERVICES CARD -->
        <div class="col-12 col-md-6 col-xl-4">
            <section class="ev-sitemap-card">
                <h2>
                    <i class="bi bi-clipboard2-pulse"></i>
                    Services
                </h2>

                <ul>
                    <li><a href="<?= BASE ?>/patient/book.php"><i class="bi bi-calendar-check"></i>Book a Vaccination</a></li>
                    <li><a href="<?= BASE ?>/hospital_register.php"><i class="bi bi-building-add"></i>Hospital Registration</a></li>
                    <li><a href="<?= BASE ?>/search.php"><i class="bi bi-search"></i>Search Directory</a></li>
                </ul>
            </section>
        </div>

        <!-- ACCOUNTS CARD -->
        <div class="col-12 col-md-6 col-xl-4">
            <section class="ev-sitemap-card">
                <h2>
                    <i class="bi bi-person-circle"></i>
                    Accounts
                </h2>

                <ul>
                    <li><a href="<?= BASE ?>/login.php"><i class="bi bi-box-arrow-in-right"></i>Login</a></li>
                    <li><a href="<?= BASE ?>/register.php"><i class="bi bi-person-plus"></i>Parent Registration</a></li>
                </ul>
            </section>
        </div>

    </div>
</section>

<?php page_close(); ?>
