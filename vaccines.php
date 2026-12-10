
<?php
require 'config.php';

page_open('Vaccines', '', 'Vaccines');

/* Existing database query - unchanged */
$sql = "
    SELECT
        v.*,
        h.id AS hospital_id,
        h.name AS hospital_name,
        h.city AS hospital_city,
        hv.stock AS available_stock
    FROM vaccines v
    LEFT JOIN hospital_vaccines hv
        ON hv.vaccine_id = v.id AND hv.stock > 0
    LEFT JOIN hospitals h
        ON h.id = hv.hospital_id
    ORDER BY v.category DESC, v.id, h.name
";

$stmt = $pdo->query($sql);
$vaccines = [];

while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $id = $r['id'];

    if (!isset($vaccines[$id])) {
        $vaccines[$id] = [
            'name' => $r['name'],
            'category' => $r['category'],
            'age_group' => $r['age_group'],
            'description' => $r['description'],
            'hospitals' => []
        ];
    }

    if ($r['hospital_id']) {
        $vaccines[$id]['hospitals'][] = [
            'name' => $r['hospital_name'],
            'city' => $r['hospital_city'],
            'stock' => $r['available_stock']
        ];
    }
}

/* Related medical images */
function vaccineImage($name) {
    $name = strtolower($name);

    $images = [
        'polio' => 'https://images.unsplash.com/photo-1584515933487-779824d29309?w=700&auto=format&fit=crop&q=85',
        'bcg' => 'https://images.unsplash.com/photo-1584982751601-97dcc096659c?w=700&auto=format&fit=crop&q=85',
        'hepatitis' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=700&auto=format&fit=crop&q=85',
        'measles' => 'https://images.unsplash.com/photo-1584362917165-526a968579e8?w=700&auto=format&fit=crop&q=85',
        'mmr' => 'https://images.unsplash.com/photo-1584515933487-779824d29309?w=700&auto=format&fit=crop&q=85',
        'pentavalent' => 'https://images.unsplash.com/photo-1584982751601-97dcc096659c?w=700&auto=format&fit=crop&q=85',
        'rotavirus' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=700&auto=format&fit=crop&q=85',
        'pneumococcal' => 'https://images.unsplash.com/photo-1584362917165-526a968579e8?w=700&auto=format&fit=crop&q=85',
        'typhoid' => 'https://images.unsplash.com/photo-1584982751601-97dcc096659c?w=700&auto=format&fit=crop&q=85'
    ];

    foreach ($images as $keyword => $image) {
        if (strpos($name, $keyword) !== false) {
            return $image;
        }
    }

    return 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=700&auto=format&fit=crop&q=85';
}
?>

<style>
/* ===============================
   VACCINE PAGE DESIGN
================================ */

.vax-page {
    max-width: 1250px;
    margin: auto;
    padding: 25px 15px 50px;
    position: relative;
    z-index: 1;
}

/* HERO */
.vax-hero {
    position: relative;
    overflow: hidden;
    border-radius: 25px;
    padding: 45px;
    margin-bottom: 30px;
    color: white;
    background:
        radial-gradient(circle at 85% 15%,rgba(69,220,204,.24),transparent 32%),
        linear-gradient(120deg,#092f49,#07536b 65%,#087f8c);
    box-shadow: 0 15px 40px rgba(7,83,107,.18);
}

.vax-hero::after {
    content: "\f48e";
    font-family: "Font Awesome 6 Free";
    font-weight: 900;
    position: absolute;
    right: 55px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 125px;
    color: rgba(255,255,255,.10);
}

.vax-hero-content {
    position: relative;
    z-index: 2;
    max-width: 700px;
}

.vax-hero-label {
    display: inline-block;
    padding: 8px 15px;
    border-radius: 30px;
    background: rgba(255,255,255,.13);
    border: 1px solid rgba(255,255,255,.18);
    color: #a5f2e8;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.vax-hero h1 {
    color: #fff;
    font-size: clamp(30px,4vw,43px);
    font-weight: 850;
    margin: 17px 0 12px;
}

.vax-hero p {
    color: rgba(255,255,255,.83);
    font-size: 15px;
    line-height: 1.8;
    margin: 0;
}

/* SEARCH */
.vax-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.vax-section-heading h2 {
    color: #092f49;
    font-weight: 800;
    font-size: 24px;
    margin: 0 0 5px;
}

.vax-section-heading p {
    color: #71848e;
    font-size: 13px;
    margin: 0;
}

.vax-search {
    position: relative;
    width: min(100%,320px);
}

.vax-search i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #087f8c;
}

.vax-search input {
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

.vax-search input:focus {
    border-color: #087f8c;
    box-shadow: 0 0 0 4px rgba(8,127,140,.10);
}

/* VACCINE CARD */
.vax-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 23px;
}

.vax-card {
    overflow: hidden;
    border-radius: 19px;
    background: #fff;
    border: 1px solid #dcebed;
    box-shadow: 0 7px 23px rgba(16,47,70,.06);
    transition: .35s ease;
    animation: vaxAppear .6s ease both;
}

.vax-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(8,127,140,.14);
    border-color: rgba(8,127,140,.35);
}

.vax-image-wrap {
    position: relative;
    height: 205px;
    overflow: hidden;
    background: #e4f4f5;
}

.vax-image-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .55s ease;
}

.vax-card:hover .vax-image-wrap img {
    transform: scale(1.07);
}

.vax-image-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(0deg,rgba(7,47,66,.58),transparent 65%);
}

.vax-image-label {
    position: absolute;
    left: 17px;
    bottom: 15px;
    color: white;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .5px;
}

.vax-image-label i {
    color: #72e6da;
    margin-right: 6px;
}

.vax-card-body {
    padding: 22px;
}

.vax-card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 12px;
}

.vax-name {
    color: #102f46;
    font-size: 21px;
    font-weight: 800;
    margin: 0;
}

.vax-tag {
    display: inline-block;
    flex-shrink: 0;
    padding: 6px 11px;
    border-radius: 20px;
    background: #e2f5f5;
    color: #087f8c;
    font-size: 11px;
    font-weight: 700;
}

.vax-detail {
    color: #607582;
    font-size: 13px;
    line-height: 1.7;
    margin: 10px 0;
}

.vax-detail strong {
    color: #102f46;
}

.vax-detail i {
    width: 19px;
    color: #087f8c;
}

/* HOSPITALS */
.vax-hospital-section {
    border-top: 1px solid #e5eeee;
    margin-top: 18px;
    padding-top: 17px;
}

.vax-hospital-title {
    color: #07536b;
    font-size: 14px;
    font-weight: 800;
    margin-bottom: 13px;
}

.vax-hospital-list {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 10px;
}

.vax-hospital {
    min-width: 0;
    padding: 12px;
    background: #f3fafa;
    border: 1px solid #dceeee;
    border-radius: 11px;
    transition: .25s;
}

.vax-hospital:hover {
    background: #eaf8f8;
    border-color: #a9d9d9;
}

.vax-hospital strong {
    display: block;
    color: #102f46;
    font-size: 13px;
    overflow-wrap: anywhere;
    margin-bottom: 6px;
}

.vax-city {
    color: #71848e;
    font-size: 11px;
    margin-bottom: 7px;
}

.vax-stock {
    color: #07834d;
    font-size: 12px;
    font-weight: 800;
}

.vax-unavailable {
    display: flex;
    align-items: center;
    gap: 9px;
    background: #fff5f5;
    color: #c23a48;
    border: 1px solid #f5dada;
    padding: 13px;
    border-radius: 10px;
    font-size: 12px;
}

/* EMPTY */
.vax-empty {
    grid-column: 1/-1;
    background: white;
    border-radius: 17px;
    border: 1px solid #dcebed;
    padding: 45px 20px;
    text-align: center;
    color: #71848e;
}

.vax-empty i {
    font-size: 38px;
    color: #087f8c;
    margin-bottom: 15px;
}

.vax-empty h3 {
    color: #102f46;
    font-weight: 800;
    font-size: 20px;
}

.vax-empty p {
    font-size: 13px;
    margin: 0;
}

.vax-count {
    color: #087f8c;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 15px;
}

@keyframes vaxAppear {
    from {opacity:0;transform:translateY(18px);}
    to {opacity:1;transform:translateY(0);}
}

/* RESPONSIVE */
@media(max-width:850px) {
    .vax-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width:576px) {
    .vax-page {
        padding: 15px 8px 35px;
    }

    .vax-hero {
        padding: 30px 22px;
        border-radius: 19px;
    }

    .vax-hero::after {
        right: 15px;
        font-size: 75px;
    }

    .vax-toolbar {
        align-items: stretch;
        flex-direction: column;
    }

    .vax-search {
        width: 100%;
    }

    .vax-card-body {
        padding: 17px;
    }

    .vax-image-wrap {
        height: 180px;
    }

    .vax-hospital-list {
        grid-template-columns: 1fr;
    }

    .vax-card-top {
        flex-wrap: wrap;
    }
}
</style>

<div class="vax-page">

    <!-- HERO SECTION -->
    <section class="vax-hero">
        <div class="vax-hero-content">

            <span class="vax-hero-label">
                <i class="fa-solid fa-shield-heart me-2"></i>
                YOUR HEALTH, OUR PRIORITY
            </span>

            <h1>Explore Our Vaccines</h1>

            <p>
                Discover essential vaccines, learn about their benefits
                and find registered hospitals with available vaccine stock.
                Your protection starts with prevention.
            </p>

        </div>
    </section>

    <!-- SEARCH AND HEADING -->
    <div class="vax-toolbar">

        <div class="vax-section-heading">
            <h2>Available Vaccines</h2>
            <p>Explore vaccine information and hospital availability.</p>
        </div>

        <div class="vax-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input
                type="search"
                id="vaxSearch"
                placeholder="Search vaccines..."
                autocomplete="off"
            >
        </div>

    </div>

    <div class="vax-count">
        <i class="fa-solid fa-syringe me-1"></i>
        <?= count($vaccines) ?> Vaccines Listed
    </div>

    <!-- VACCINE CARDS -->
    <div class="vax-grid" id="vaxGrid">

        <?php if (empty($vaccines)): ?>

            <div class="vax-empty">
                <i class="fa-solid fa-syringe"></i>
                <h3>No Vaccines Available</h3>
                <p>There are no vaccine records available at the moment.</p>
            </div>

        <?php else: ?>

            <?php foreach ($vaccines as $v): ?>

                <article class="vax-card">

                    <!-- VACCINE IMAGE -->
                    <div class="vax-image-wrap">

                        <img
                            src="<?= e(vaccineImage($v['name'])) ?>"
                            alt="<?= e($v['name']) ?> vaccine medical image"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=700&auto=format&fit=crop&q=85';"
                        >

                        <div class="vax-image-overlay"></div>

                        <div class="vax-image-label">
                            <i class="fa-solid fa-shield-heart"></i>
                            VACCINE INFORMATION
                        </div>

                    </div>

                    <div class="vax-card-body">

                        <div class="vax-card-top">

                            <h3 class="vax-name">
                                <?= e($v['name']) ?>
                            </h3>

                            <span class="vax-tag">
                                <?= e($v['category']) ?>
                            </span>

                        </div>

                        <div class="vax-detail">
                            <i class="fa-solid fa-child"></i>
                            <strong>Recommended Age:</strong>
                            <?= e($v['age_group']) ?>
                        </div>

                        <div class="vax-detail">
                            <i class="fa-solid fa-circle-info"></i>
                            <strong>About this Vaccine:</strong><br>
                            <?= e($v['description']) ?>
                        </div>

                        <div class="vax-detail">
                            <i class="fa-solid fa-hospital"></i>
                            <strong>Registered Hospitals:</strong>
                            <?= count($v['hospitals']) ?>
                        </div>

                        <!-- HOSPITAL STOCK -->
                        <div class="vax-hospital-section">

                            <div class="vax-hospital-title">
                                <i class="fa-solid fa-location-dot me-2"></i>
                                Available Hospitals
                            </div>

                            <?php if (!empty($v['hospitals'])): ?>

                                <div class="vax-hospital-list">

                                    <?php foreach ($v['hospitals'] as $h): ?>

                                        <div class="vax-hospital">
                                            <div class="vax-city">
                                                <i class="fa-solid fa-location-dot me-1"></i>
                                                <?= e($h['city'] ?: 'City not specified') ?>
                                            </div>

                                            <div class="vax-stock">
                                                <i class="fa-solid fa-circle-check me-1"></i>
                                                <?= (int)$h['stock'] ?> Doses Available
                                            </div>

                                        </div>

                                    <?php endforeach; ?>

                                </div>

                            <?php else: ?>

                                <div class="vax-unavailable">
                                    <i class="fa-solid fa-circle-exclamation"></i>
                                    Currently unavailable at registered hospitals.
                                </div>

                            <?php endif; ?>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

        <div class="vax-empty" id="vaxNoResults" style="display:none;">
            <i class="fa-solid fa-magnifying-glass"></i>
            <h3>No Matching Vaccine</h3>
            <p>Try searching with another vaccine name.</p>
        </div>

    </div>

</div>

<script>
const vaxSearch = document.getElementById('vaxSearch');

if (vaxSearch) {
    vaxSearch.addEventListener('input', function () {

        const query = this.value.toLowerCase().trim();

        const cards = document.querySelectorAll('.vax-card');
        const noResults = document.getElementById('vaxNoResults');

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
