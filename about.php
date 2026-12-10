
<?php
require 'config.php';
page_open('About Us', '', 'About Us');
?>

<section class="ev-about-hero">
    <div class="ev-about-content">
        <span class="ev-eyebrow">ABOUT eVACCINE</span>
        <h1>Protecting Lives Through <span>Smart Vaccination</span></h1>
        <p>
            Making vaccination easier, safer and more accessible
            for every family through our digital healthcare platform.
        </p>
        <a href="<?= BASE ?>/hospitals.php" class="ev-main-btn">
            Explore Hospitals →
        </a>
    </div>
</section>

<div class="ev-about-video">
    <video autoplay muted loop playsinline controls>
        <source src="<?= BASE ?>/assets/istockphoto-1221621326-640_adpp_is.mp4" type="video/mp4">
    </video>
</div>
<section class="ev-about-intro">
    <div class="ev-about-image"></div>

    <div class="ev-about-text">
        <span class="ev-eyebrow">WHO WE ARE</span>
        <h2>Your Health. Our Priority.</h2>
        <p>
            eVaccine is a vaccination management platform designed
            to help families manage their children's vaccination
            journey in a simple and organized way.
        </p>
        <p>
            Our platform helps parents find hospitals, explore
            available vaccines, book appointments and maintain
            vaccination records in one convenient place.
        </p>
        <a href="<?= BASE ?>/vaccines.php" class="ev-main-btn">
            Explore Vaccines →
        </a>
    </div>
</section>


<section class="ev-about-mission">
    <div class="ev-section-heading">
        <span class="ev-eyebrow">OUR PURPOSE</span>
        <h2>What Makes eVaccine Special?</h2>
        <p>Simple digital healthcare solutions for families and hospitals.</p>
    </div>

    <div class="ev-feature-grid">
        <div class="ev-feature">
            <div class="ev-feature-icon">✚</div>
            <h3>Our Mission</h3>
            <p>
                To make vaccination management easier and help
                families stay organized with their vaccination records.
            </p>
        </div>

        <div class="ev-feature">
            <div class="ev-feature-icon">◇</div>
            <h3>Our Vision</h3>
            <p>
                To support a healthier future through accessible
                digital vaccination services.
            </p>
        </div>

        <div class="ev-feature">
            <div class="ev-feature-icon">✓</div>
            <h3>Our Commitment</h3>
            <p>
                To provide a simple platform for appointment
                booking, hospital discovery and record management.
            </p>
        </div>
    </div>
</section>

<section class="ev-about-bottom">
    <h2>Take the Next Step Towards Better Health</h2>
    <p>Explore vaccines and find a hospital for your vaccination needs.</p>
    <a href="<?= BASE ?>/patient/book.php" class="ev-main-btn ev-white-btn">
        Book an Appointment →
    </a>
</section>

<?php page_close(); ?>
