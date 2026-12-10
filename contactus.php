
<?php
require 'config.php';
page_open('Contact Us', '', 'Contact Us');
?>

<section class="ev-contact-hero">
    <span class="ev-eyebrow">GET IN TOUCH</span>
    <h1>We're Here to <span>Help You</span></h1>
    <p>
        Have a question about vaccination, appointments or hospitals?
        We'd love to hear from you.
    </p>
</section>

<section class="ev-contact-layout">

    <!-- CONTACT INFORMATION -->
    <div class="ev-contact-info">

        <span class="ev-eyebrow">CONTACT INFORMATION</span>

        <h2>Let's Connect</h2>

        <p>
            Reach out to us for assistance with using the
            eVaccine platform.
        </p>

        <a href="mailto:admin@vms.com?subject=eVaccine%20Support%20Request"
           class="ev-contact-item">

            <div class="ev-contact-icon">
                <i class="fa-regular fa-envelope"></i>
            </div>

            <div>
                <h3>Email Support</h3>
                <p>Click here to contact our support team.</p>
                <small>admin@vms.com</small>
            </div>

        </a>

        <a href="<?= BASE ?>/hospitals.php"
           class="ev-contact-item">

            <div class="ev-contact-icon">
                <i class="fa-solid fa-hospital"></i>
            </div>

            <div>
                <h3>Hospital Information</h3>
                <p>Explore registered hospitals through our platform.</p>
                <small>View Registered Hospitals →</small>
            </div>

        </a>

        <a href="#feedback-form"
           class="ev-contact-item">

            <div class="ev-contact-icon">
                <i class="fa-solid fa-headset"></i>
            </div>

            <div>
                <h3>Online Assistance</h3>
                <p>Click here to send your question or feedback.</p>
                <small>Get Online Assistance →</small>
            </div>

        </a>

    </div>

    <!-- FEEDBACK FORM -->
    <div class="ev-contact-form" id="feedback-form">

        <h2>Feedback Form</h2>

        <p>Fill in your details and tell us how we can help.</p>

        <?php if (isset($_GET['error'])): ?>

            <div class="contact-error">
                Message could not be sent. Please try again.
            </div>

        <?php endif; ?>

        <form action="contact_save.php" method="POST">

            <label>Your Name</label>

            <input type="text"
                   name="name"
                   placeholder="Enter your full name"
                   maxlength="100"
                   required>

            <label>Email Address</label>

            <input type="email"
                   name="email"
                   placeholder="Enter your email"
                   maxlength="150"
                   required>

            <label>Your Message</label>

            <textarea name="message"
                      rows="5"
                      placeholder="Write your message..."
                      required></textarea>

            <button type="submit" class="ev-main-btn">
                Send Message <i class="fa-solid fa-paper-plane"></i>
            </button>

        </form>

    </div>

</section>

<!-- SUCCESS POPUP -->
<?php if (isset($_GET['success'])): ?>

<div class="feedback-popup-overlay" id="feedbackPopup">

    <div class="feedback-popup">

        <div class="feedback-success-icon">
            <i class="fa-solid fa-check"></i>
        </div>

        <h2>Thank You!</h2>

        <h3>feedback submitted!</h3>

        <p>
            Thank you for sharing your valuable feedback
            with our eVaccine team.
        </p>

        <button type="button"
                onclick="closeFeedbackPopup()"
                class="feedback-popup-btn">
            OK
        </button>

    </div>

</div>

<?php endif; ?>

<style>

/* SUCCESS POPUP */

.feedback-popup-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.65);
    backdrop-filter: blur(6px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 99999;
    padding: 20px;
    animation: popupFade 0.3s ease;
}

.feedback-popup {
    background: #ffffff;
    width: 100%;
    max-width: 430px;
    padding: 40px 30px;
    border-radius: 22px;
    text-align: center;
    box-shadow: 0 20px 60px rgba(0,0,0,0.2);
    animation: popupSlide 0.4s ease;
}

.feedback-success-icon {
    width: 75px;
    height: 75px;
    background: #dcfce7;
    color: #16a34a;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 35px;
    margin: 0 auto 22px;
    animation: successPop 0.5s ease;
}

.feedback-popup h2 {
    font-size: 28px;
    color: #123b50;
    font-weight: 800;
    margin-bottom: 12px;
}

.feedback-popup h3 {
    font-size: 18px;
    color: #16a34a;
    margin-bottom: 12px;
    font-weight: 700;
}

.feedback-popup p {
    color: #64748b;
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 25px;
}

.feedback-popup-btn {
    background: linear-gradient(135deg, #0e9f8f, #087c83);
    color: #fff;
    border: none;
    padding: 12px 45px;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
}

.feedback-popup-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(14,159,143,0.3);
}

@keyframes popupFade {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes popupSlide {
    from {
        opacity: 0;
        transform: translateY(25px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes successPop {
    0% { transform: scale(0); }
    70% { transform: scale(1.15); }
    100% { transform: scale(1); }
}

</style>

<script>
function closeFeedbackPopup() {

    const popup = document.getElementById('feedbackPopup');

    if (popup) {
        popup.style.display = 'none';
    }

    // Remove success parameter so popup does not appear again
    const url = new URL(window.location.href);
    url.searchParams.delete('success');

    window.history.replaceState({}, document.title, url);
}
</script>

<?php page_close(); ?>
