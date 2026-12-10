
<?php
require 'config.php';

page_open('Hospitals', '', 'Hospitals');

/* EXISTING HOSPITAL DATA AND COUNTS */
$stmt = $pdo->query("
    SELECT h.*,
    (SELECT COUNT(*) FROM doctors
     WHERE hospital_id=h.id) nd,

    (SELECT COUNT(*) FROM hospital_vaccines
     WHERE hospital_id=h.id AND stock>0) nv

    FROM hospitals h
    ORDER BY name
");

$hospitals = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* DEFAULT HOSPITAL PICTURES */
$hospitalImages = [
    'https://images.unsplash.com/photo-1587351021759-3e566b6af7cc?w=900&auto=format&fit=crop&q=85',
    'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=900&auto=format&fit=crop&q=85',
    'https://images.unsplash.com/photo-1538108149393-fbbd81895907?w=900&auto=format&fit=crop&q=85',
    'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=900&auto=format&fit=crop&q=85'
];
?>

<style>
/* =====================================
   HOSPITAL PAGE - PREMIUM OCEAN DESIGN
===================================== */

.hosp-page {
    max-width: 1250px;
    margin: auto;
    padding: 22px 12px 45px;
    position: relative;
    z-index: 1;
}

/* HERO */
.hosp-hero {
    position: relative;
    overflow: hidden;
    padding: 43px;
    border-radius: 25px;
    margin-bottom: 25px;
    color: white;
    background:
        radial-gradient(circle at 85% 15%,rgba(75,224,215,.22),transparent 35%),
        linear-gradient(120deg,#092f49,#07536b 60%,#087f8c);
    box-shadow: 0 15px 40px rgba(7,83,107,.18);
}

.hosp-hero::after {
    content: "\f0f8";
    font-family: "Font Awesome 6 Free";
    font-weight: 900;
    position: absolute;
    right: 55px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 130px;
    color: rgba(255,255,255,.10);
}

.hosp-hero-content {
    position: relative;
    z-index: 2;
    max-width: 700px;
}

.hosp-label {
    display: inline-block;
    padding: 8px 15px;
    border-radius: 30px;
    background: rgba(255,255,255,.13);
    border: 1px solid rgba(255,255,255,.20);
    color: #a5f2e8;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.3px;
}

.hosp-hero h1 {
    color: #fff;
    font-size: clamp(30px,4vw,43px);
    font-weight: 850;
    margin: 17px 0 12px;
}

.hosp-hero p {
    color: rgba(255,255,255,.84);
    font-size: 15px;
    line-height: 1.8;
    margin: 0;
}

/* REGISTER BANNER */
.hosp-register-banner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 23px 27px;
    border-radius: 17px;
    background: linear-gradient(120deg,#e8f8f7,#f2fbff);
    border: 1px solid #d1ebeb;
    margin-bottom: 30px;
    transition: .3s ease;
}

.hosp-register-banner:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(8,127,140,.10);
}

.hosp-register-content {
    display: flex;
    align-items: center;
    gap: 16px;
}

.hosp-register-icon {
    width: 53px;
    height: 53px;
    display: flex;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    border-radius: 15px;
    background: linear-gradient(135deg,#087f8c,#07536b);
    color: white;
    font-size: 22px;
}

.hosp-register-content h3 {
    color: #092f49;
    font-size: 17px;
    font-weight: 800;
    margin: 0 0 5px;
}

.hosp-register-content p {
    color: #657d87;
    font-size: 13px;
    margin: 0;
}

.hosp-register-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 13px 20px;
    border-radius: 11px;
    text-decoration: none;
    white-space: nowrap;
    color: white;
    background: linear-gradient(120deg,#087f8c,#07536b);
    font-size: 13px;
    font-weight: 800;
    transition: .3s;
}

.hosp-register-btn:hover {
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(8,127,140,.23);
}

/* TOOLBAR */
.hosp-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 22px;
}

.hosp-section-heading h2 {
    color: #092f49;
    font-size: 24px;
    font-weight: 850;
    margin: 0 0 5px;
}

.hosp-section-heading p {
    color: #71848e;
    font-size: 13px;
    margin: 0;
}

.hosp-search {
    position: relative;
    width: min(100%,320px);
}

.hosp-search i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #087f8c;
}

.hosp-search input {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #d6e8eb;
    background: white;
    border-radius: 12px;
    padding: 13px 15px 13px 43px;
    outline: none;
    color: #294b59;
    transition: .3s;
}

.hosp-search input:focus {
    border-color: #087f8c;
    box-shadow: 0 0 0 4px rgba(8,127,140,.10);
}

/* GRID */
.hosp-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 23px;
}

.hosp-card {
    overflow: hidden;
    border-radius: 19px;
    background: white;
    border: 1px solid #dcebed;
    box-shadow: 0 7px 23px rgba(16,47,70,.06);
    transition: .35s ease;
    animation: hospAppear .6s ease both;
}

.hosp-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(8,127,140,.14);
    border-color: rgba(8,127,140,.35);
}

/* IMAGE */
.hosp-image {
    height: 205px;
    position: relative;
    overflow: hidden;
    background: #e3f3f4;
}

.hosp-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .55s ease;
}

.hosp-card:hover .hosp-image img {
    transform: scale(1.07);
}

.hosp-image::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(0deg,rgba(7,47,66,.60),transparent 65%);
    pointer-events: none;
}

.hosp-image-caption {
    position: absolute;
    left: 18px;
    bottom: 16px;
    z-index: 2;
    color: white;
    font-size: 12px;
    font-weight: 700;
}

.hosp-image-caption i {
    color: #72e6da;
    margin-right: 6px;
}

/* CARD BODY */
.hosp-card-body {
    padding: 22px;
}

.hosp-card-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 15px;
}

.hosp-name {
    color: #102f46;
    font-size: 20px;
    font-weight: 850;
    line-height: 1.35;
    margin: 0;
    overflow-wrap: anywhere;
}

.hosp-type {
    display: inline-block;
    flex-shrink: 0;
    padding: 6px 10px;
    border-radius: 20px;
    background: #e2f5f5;
    color: #087f8c;
    font-size: 10px;
    font-weight: 800;
}

/* DETAILS */
.hosp-detail {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    margin: 12px 0;
    color: #607582;
    font-size: 13px;
    line-height: 1.6;
}

.hosp-detail i {
    color: #087f8c;
    width: 17px;
    flex-shrink: 0;
    margin-top: 3px;
}

.hosp-detail strong {
    color: #294b59;
}

.hosp-phone {
    color: #087f8c;
    font-weight: 700;
}

/* STATS */
.hosp-stats {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 12px;
    margin-top: 20px;
    padding-top: 17px;
    border-top: 1px solid #e5eeee;
}

.hosp-stat {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 12px;
    border-radius: 11px;
    background: #f1f9fa;
}

.hosp-stat-icon {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: #dff3f3;
    color: #087f8c;
    flex-shrink: 0;
}

.hosp-stat strong {
    display: block;
    color: #102f46;
    font-size: 19px;
    line-height: 1.2;
}

.hosp-stat span {
    color: #71848e;
    font-size: 11px;
}

/* BUTTONS */
.hosp-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.hosp-action {
    flex: 1;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 7px;
    padding: 12px 10px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
    transition: .3s;
}

.hosp-action-details {
    color: #087f8c;
    background: #e8f7f7;
    border: 1px solid #d4ebeb;
}

.hosp-action-details:hover {
    color: white;
    background: #087f8c;
}

.hosp-action-book {
    color: white;
    background: linear-gradient(120deg,#087f8c,#07536b);
}

.hosp-action-book:hover {
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 7px 16px rgba(8,127,140,.20);
}

/* EMPTY STATE */
.hosp-empty {
    grid-column: 1/-1;
    padding: 45px 20px;
    text-align: center;
    background: white;
    border: 1px solid #dcebed;
    border-radius: 17px;
    color: #71848e;
}

.hosp-empty i {
    font-size: 40px;
    color: #087f8c;
    margin-bottom: 15px;
}

.hosp-empty h3 {
    color: #102f46;
    font-size: 20px;
    font-weight: 800;
}

.hosp-empty p {
    font-size: 13px;
    margin: 0;
}

@keyframes hospAppear {
    from {
        opacity: 0;
        transform: translateY(18px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* RESPONSIVE */
@media(max-width:850px) {
    .hosp-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width:600px) {
    .hosp-page {
        padding: 14px 7px 35px;
    }

    .hosp-hero {
        padding: 30px 22px;
        border-radius: 19px;
    }

    .hosp-hero::after {
        right: 12px;
        font-size: 75px;
    }

    .hosp-register-banner {
        align-items: flex-start;
        flex-direction: column;
        padding: 20px;
    }

    .hosp-register-btn {
        width: 100%;
        box-sizing: border-box;
    }

    .hosp-toolbar {
        align-items: stretch;
        flex-direction: column;
    }

    .hosp-search {
        width: 100%;
    }

    .hosp-card-body {
        padding: 17px;
    }

    .hosp-image {
        height: 180px;
    }

    .hosp-card-header {
        flex-wrap: wrap;
    }

    .hosp-actions {
        flex-direction: column;
    }
}
</style>

<div class="hosp-page">

    <!-- HERO -->
    <section class="hosp-hero">
        <div class="hosp-hero-content">

            <span class="hosp-label">
                <i class="fa-solid fa-heart-pulse me-2"></i>
                CONNECTED HEALTHCARE NETWORK
            </span>

            <h1>Find Trusted Hospitals</h1>

            <p>
                Explore registered healthcare facilities, check available
                doctors and vaccines, and book your vaccination appointment
                at a hospital that suits your needs.
            </p>

        </div>
    </section>

    <!-- REGISTER BANNER -->
    <section class="hosp-register-banner">

        <div class="hosp-register-content">

            <div class="hosp-register-icon">
                <i class="fa-solid fa-hospital"></i>
            </div>

            <div>
                <h3>Are You a Hospital?</h3>
                <p>
                    Join our healthcare network and connect with more patients.
                </p>
            </div>

        </div>

        <a href="<?= BASE ?>/hospital_register.php"
           class="hosp-register-btn">
            <i class="fa-solid fa-plus-circle"></i>
            Register Your Hospital
        </a>

    </section>

    <!-- SEARCH -->
    <div class="hosp-toolbar">

        <div class="hosp-section-heading">
            <h2>Registered Hospitals</h2>
            <p>Explore hospitals and their available services.</p>
        </div>

        <div class="hosp-search">
            <i class="fa-solid fa-magnifying-glass"></i>

            <input
                type="search"
                id="hospitalSearch"
                placeholder="Search hospital or city..."
                autocomplete="off"
            >
        </div>

    </div>

    <!-- HOSPITAL CARDS -->
    <div class="hosp-grid" id="hospitalGrid">

        <?php if (empty($hospitals)): ?>

            <div class="hosp-empty">
                <i class="fa-solid fa-hospital"></i>
                <h3>No Hospitals Available</h3>
                <p>Registered hospitals will appear here.</p>
            </div>

        <?php else: ?>

            <?php foreach ($hospitals as $index => $h): ?>

                <?php
                    /*
                     * PRIORITY:
                     * 1. Hospital's own uploaded picture
                     * 2. Default sample picture
                     */

                    $hasImage = !empty($h['image_path']) &&
                        is_file(__DIR__ . '/' . $h['image_path']);

                    if ($hasImage) {
                        $image = BASE . '/' . $h['image_path'];
                    } else {
                        $image = $hospitalImages[$index % count($hospitalImages)];
                    }

                    $type = $h['hospital_type'] ?? 'Healthcare Facility';

                    $open = !empty($h['open_time'])
                        ? substr($h['open_time'], 0, 5)
                        : 'N/A';

                    $close = !empty($h['close_time'])
                        ? substr($h['close_time'], 0, 5)
                        : 'N/A';
                ?>

                <article class="hosp-card">

                    <!-- HOSPITAL IMAGE -->
                    <div class="hosp-image">

                        <img
                            src="<?= e($image) ?>"
                            alt="<?= e($h['name']) ?> hospital"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='<?= e($hospitalImages[$index % count($hospitalImages)]) ?>';"
                        >

                        <div class="hosp-image-caption">
                            <i class="fa-solid fa-shield-heart"></i>
                            REGISTERED HEALTHCARE FACILITY
                        </div>

                    </div>

                    <div class="hosp-card-body">

                        <!-- NAME -->
                        <div class="hosp-card-header">

                            <h3 class="hosp-name">
                                <?= e($h['name']) ?>
                            </h3>

                            <span class="hosp-type">
                                <?= e($type) ?>
                            </span>

                        </div>

                        <!-- LOCATION -->
                        <div class="hosp-detail">
                            <i class="fa-solid fa-location-dot"></i>

                            <div>
                                <strong>Location:</strong><br>
                                <?= e($h['city'] ?: 'City not specified') ?>
                                <br>
                                <?= e($h['address'] ?: 'Address not specified') ?>
                            </div>
                        </div>

                        <!-- PHONE -->
                        <div class="hosp-detail">
                            <i class="fa-solid fa-phone"></i>

                            <div>
                                <strong>Contact:</strong>
                                <span class="hosp-phone">
                                    <?= e($h['phone'] ?: 'Not provided') ?>
                                </span>
                            </div>
                        </div>

                        <!-- TIMINGS -->
                        <div class="hosp-detail">
                            <i class="fa-solid fa-clock"></i>

                            <div>
                                <strong>Working Hours:</strong><br>
                                <?= e($h['working_days'] ?: 'Not specified') ?>
                                <br>
                                <?= e($open) ?> - <?= e($close) ?>
                            </div>
                        </div>

                        <!-- STATS -->
                        <div class="hosp-stats">

                            <div class="hosp-stat">
                                <div class="hosp-stat-icon">
                                    <i class="fa-solid fa-user-doctor"></i>
                                </div>

                                <div>
                                    <strong><?= (int)$h['nd'] ?></strong>
                                    <span>Doctors</span>
                                </div>
                            </div>

                            <div class="hosp-stat">
                                <div class="hosp-stat-icon">
                                    <i class="fa-solid fa-syringe"></i>
                                </div>

                                <div>
                                    <strong><?= (int)$h['nv'] ?></strong>
                                    <span>Available Vaccines</span>
                                </div>
                            </div>

                        </div>

                        <!-- ACTIONS -->
                        <div class="hosp-actions">

                            <a
                                class="hosp-action hosp-action-details"
                                href="hospital_view.php?id=<?= (int)$h['id'] ?>"
                            >
                                <i class="fa-solid fa-circle-info"></i>
                                View Details
                            </a>

                            <a
                                class="hosp-action hosp-action-book"
                                href="<?= BASE ?>/patient/book.php?hospital=<?= (int)$h['id'] ?>"
                            >
                                <i class="fa-solid fa-calendar-check"></i>
                                Book Appointment
                            </a>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

        <div class="hosp-empty" id="hospitalNoResults" style="display:none;">
            <i class="fa-solid fa-magnifying-glass"></i>
            <h3>No Matching Hospital</h3>
            <p>Try searching with another hospital name or city.</p>
        </div>

    </div>

</div>

<script>
const hospitalSearch = document.getElementById('hospitalSearch');

if (hospitalSearch) {

    hospitalSearch.addEventListener('input', function() {

        const query = this.value.toLowerCase().trim();
        const cards = document.querySelectorAll('.hosp-card');
        const noResults = document.getElementById('hospitalNoResults');

        let visible = 0;

        cards.forEach(function(card) {

            const matches = card.textContent.toLowerCase().includes(query);

            card.style.display = matches ? '' : 'none';

            if (matches) {
                visible++;
            }

        });

        if (noResults) {
            noResults.style.display =
                visible === 0 && cards.length > 0 ? 'block' : 'none';
        }

    });

}
</script>

<?php page_close(); ?>
