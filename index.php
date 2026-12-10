
<?php
require 'config.php';
page_open('Home', '', 'Home');
?>

<!-- HERO SECTION -->
<section class="ev-home-hero">
    <div class="ev-hero-content">
        <span class="ev-home-label">
            <i class="fa-solid fa-shield-heart"></i>
            ADVANCING HEALTHCARE THROUGH SMARTER VACCINATION
        </span>

        <h1>Protecting Lives, Building a <span>Healthier Future</span></h1>

        <p>
            Welcome to eVaccine, your smart vaccination management platform.
            Explore essential vaccines, discover registered hospitals,
            schedule appointments and securely manage your family's
            vaccination records — all in one convenient place.
        </p>

        <div class="ev-hero-buttons">
            <a href="<?= BASE ?>/patient/book.php" class="ev-home-btn">
                <i class="fa-solid fa-calendar-check"></i>
                Book an Appointment
            </a>

            <a href="<?= BASE ?>/hospitals.php" class="ev-outline-btn">
                Explore Hospitals
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="ev-hero-trust">
            <span><i class="fa-solid fa-check-circle"></i> Convenient Booking</span>
            <span><i class="fa-solid fa-check-circle"></i> Organized Health Records</span>
            <span><i class="fa-solid fa-check-circle"></i> Hospital Information</span>
        </div>
    </div>

    <div class="ev-hero-side-card">
        <div class="ev-side-icon">
            <i class="fa-solid fa-heart-pulse"></i>
        </div>
        <h3>Your Health Matters</h3>
        <p>Take a proactive step towards better health with accessible vaccination information and organized healthcare services.</p>
        <a href="<?= BASE ?>/vaccines.php">
            Explore Our Vaccines <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>

    <div class="ev-hero-video-card">

        <div class="ev-video-badge">
            <i class="fa-solid fa-heart-pulse"></i>
            CHILD HEALTHCARE
        </div>

        <video autoplay muted loop playsinline poster="<?= BASE ?>/assets/images/child-vaccine.svg">
            <source src="<?= BASE ?>/assets/istockphoto-1366150628-640_adpp_is.mp4" type="video/mp4">
            Your browser does not support video.
        </video>

        <div class="ev-video-caption">
            <span>PROTECTING THE NEXT GENERATION</span>
            <h3>A Healthier Childhood Starts with Prevention</h3>
            <p>Every vaccination is a step towards a safer tomorrow.</p>
        </div>

    </div>
</section>

<!-- CHILD VACCINATION SECTION -->
<section class="child-vaccine-section row g-0">

    <div class="child-vaccine-image col-12 col-md-6">
        <img src="https://images.unsplash.com/photo-1516627145497-ae6968895b74?w=700"
             alt="Child Healthcare">
    </div>

    <div class="child-vaccine-content col-12 col-md-6">
        <span class="child-label">PEDIATRIC HEALTHCARE</span>

        <h2>Give Your Child a
            <span>Healthy Future</span>
        </h2>

        <p>
            Protect your little ones with timely vaccinations.
            Keep track of important vaccines and give your
            children a healthier and safer future.
        </p>

        <div class="child-vaccine-points">
            <p>✓ Complete Child Vaccination</p>
            <p>✓ Track Vaccination Records</p>
            <p>✓ Find Nearby Hospitals</p>
        </div>

        <a href="patient/book.php" class="child-vaccine-btn">
            Book Child Vaccination
        </a>
    </div>

</section>


<!-- INTRODUCTION -->
<section class="ev-home-intro">
    <div class="ev-intro-image">
        <div class="ev-image-caption">
            <i class="fa-solid fa-shield-heart"></i>
            Better Healthcare. Brighter Futures.
        </div>
    </div>

    <div class="ev-intro-content">
        <span class="ev-section-tag">WELCOME TO eVACCINE</span>
        <h2>Making Vaccination Management Easier and Smarter</h2>

        <p>
            eVaccine is a digital healthcare platform developed to simplify
            vaccination management for individuals, parents and families.
            It brings essential vaccination services together, helping users
            access hospital information, schedule appointments and maintain
            organized vaccination records through one convenient system.
        </p>

        <div class="ev-intro-points">
            <div><i class="fa-solid fa-circle-check"></i>
                <span>Explore vaccines and registered healthcare facilities</span></div>
            <div><i class="fa-solid fa-circle-check"></i>
                <span>Schedule vaccination appointments conveniently</span></div>
            <div><i class="fa-solid fa-circle-check"></i>
                <span>Maintain and review children's vaccination records</span></div>
        </div>

        <a href="<?= BASE ?>/about.php" class="ev-home-btn">
            Discover eVaccine <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
</section>

<!-- SERVICES -->
<section class="ev-home-services">
    <div class="ev-home-heading">
        <span class="ev-section-tag">OUR SERVICES</span>
        <h2>Complete Vaccination Support in One Platform</h2>
        <p>Discover convenient digital services designed to make healthcare management more organized and accessible.</p>
    </div>

    <div class="ev-service-grid">

        <a href="<?= BASE ?>/vaccines.php" class="ev-service-card">
            <div class="ev-service-icon">
                <i class="fa-solid fa-syringe"></i>
            </div>
            <h3>Vaccine Information</h3>
            <p>Explore vaccine details and understand their role in preventing infectious diseases.</p>
            <span>Explore Vaccines <i class="fa-solid fa-arrow-right"></i></span>
        </a>

        <a href="<?= BASE ?>/hospitals.php" class="ev-service-card">
            <div class="ev-service-icon">
                <i class="fa-solid fa-hospital"></i>
            </div>
            <h3>Hospital Directory</h3>
            <p>Find registered hospitals and explore their available vaccination facilities.</p>
            <span>Discover Hospitals <i class="fa-solid fa-arrow-right"></i></span>
        </a>

        <a href="<?= BASE ?>/patient/book.php" class="ev-service-card">
            <div class="ev-service-icon">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <h3>Online Appointment</h3>
            <p>Request vaccination appointments through a simple and convenient booking process.</p>
            <span>Schedule Now <i class="fa-solid fa-arrow-right"></i></span>
        </a>

        <a href="<?= BASE ?>/patient/history.php" class="ev-service-card">
            <div class="ev-service-icon">
                <i class="fa-solid fa-file-medical"></i>
            </div>
            <h3>Digital Vaccination Records</h3>
            <p>Keep track of vaccination history and access your family's health records.</p>
            <span>View Records <i class="fa-solid fa-arrow-right"></i></span>
        </a>

    </div>
</section>

<!-- HOW IT WORKS -->
<section class="ev-home-process">
    <div class="ev-home-heading">
        <span class="ev-section-tag">HOW IT WORKS</span>
        <h2>Your Vaccination Journey, Simplified</h2>
        <p>Follow four simple steps to get started with the eVaccine platform.</p>
    </div>

    <div class="ev-process-grid">

        <a href="<?= BASE ?>/register.php" class="ev-process-card">
            <div class="ev-process-number">01</div>
            <i class="fa-solid fa-user-plus"></i>
            <h3>Create Your Account</h3>
            <p>Register on eVaccine to access personalized patient services.</p>
            <span class="ev-process-link">Get Started
                <i class="fa-solid fa-arrow-right"></i>
            </span>
        </a>

        <a href="<?= BASE ?>/hospitals.php" class="ev-process-card">
            <div class="ev-process-number">02</div>
            <i class="fa-solid fa-hospital-user"></i>
            <h3>Explore Hospitals</h3>
            <p>Browse registered hospitals and review their vaccination services.</p>
            <span class="ev-process-link">Find a Hospital
                <i class="fa-solid fa-arrow-right"></i>
            </span>
        </a>

        <a href="<?= BASE ?>/patient/book.php" class="ev-process-card">
            <div class="ev-process-number">03</div>
            <i class="fa-solid fa-calendar-days"></i>
            <h3>Schedule an Appointment</h3>
            <p>Choose your vaccination details and submit an appointment request.</p>
            <span class="ev-process-link">Book Appointment
                <i class="fa-solid fa-arrow-right"></i>
            </span>
        </a>

        <a href="<?= BASE ?>/patient/history.php" class="ev-process-card">
            <div class="ev-process-number">04</div>
            <i class="fa-solid fa-shield-heart"></i>
            <h3>Manage Vaccination Records</h3>
            <p>Review and keep your family's vaccination history organized.</p>
            <span class="ev-process-link">Track Records
                <i class="fa-solid fa-arrow-right"></i>
            </span>
        </a>

    </div>
</section>

<!-- HEALTH AWARENESS -->
<section class="ev-home-awareness">
    <div>
        <span class="ev-section-tag">BUILDING HEALTH AWARENESS</span>
        <h2>Prevention is the Foundation of a Healthier Tomorrow.</h2>
        <p>
            Vaccination plays an important role in protecting individuals
            and communities from preventable diseases. Staying informed
            and following recommended vaccination schedules can help
            support a healthier future. Always consult qualified
            healthcare professionals for medical guidance.
        </p>
        <a href="<?= BASE ?>/vaccines.php" class="ev-home-btn">
            Explore Vaccine Information <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
</section>

<!-- FINAL CTA -->
<section class="ev-home-cta">
    <div class="ev-cta-icon">
        <i class="fa-solid fa-heart"></i>
    </div>

    <h2>Take the First Step Towards a Healthier Family</h2>
    <p>Join eVaccine and make vaccination management more convenient, organized and accessible.</p>

    <a href="<?= BASE ?>/register.php" class="ev-cta-btn">
        Register Today <i class="fa-solid fa-arrow-right"></i>
    </a>
</section>

<!-- QUICK LINKS -->
<section class="ev-home-quicklinks">
    <a href="<?= BASE ?>/about.php">About eVaccine</a>
    <a href="<?= BASE ?>/contactus.php">Contact Our Team</a>
    <a href="<?= BASE ?>/vaccines.php">Vaccine Information</a>
    <a href="<?= BASE ?>/hospitals.php">Find Hospitals</a>
    <a href="<?= BASE ?>/login.php">Patient Login</a>
</section>

<?php page_close(); ?>
