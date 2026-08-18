<?php
/**
 * About page — the restaurant's story, values and hours.
 */

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/settings.php';

$page_title = 'About';
$page_meta  = ['description' => 'Learn the story behind ' . APP_NAME . ' — heritage recipes, contemporary technique.'];
$headerActive = 'About';
$body_class  = 'page-about';
$page_hero_title = 'Our Story';
$page_hero_tag   = 'Since 2012';
$page_hero_sub   = 'From a family kitchen to a celebrated dining room.';

$pdo = db();

$aboutText = setting('about_text',
    'From a small family kitchen to a celebrated dining room, ' . APP_NAME .
    ' blends heritage recipes with bold, contemporary technique.');

$stats = [
    ['value' => 14,  'suffix' => '+', 'label' => 'Years of service'],
    ['value' => 40,  'suffix' => '+', 'label' => 'Dishes on rotation'],
    ['value' => 120, 'suffix' => 'k', 'label' => 'Guests welcomed'],
    ['value' => 4.9, 'suffix' => '',  'label' => 'Average rating'],
];

require BASE_PATH . 'includes/header.php';
require BASE_PATH . 'includes/sections/page-hero.php';
?>
<section class="section section--alt">
    <div class="container">
        <div class="about-grid">
            <div class="about-grid__media">
                <img src="<?= e(image_src('gallery', null, 'Our Restaurant')); ?>"
                     alt="Inside <?= e(APP_NAME); ?>" loading="lazy">
            </div>
            <div class="about-grid__body">
                <span class="section-tag">Our Story</span>
                <h2 class="section-title">A Modern Take on Timeless Dining</h2>
                <p class="about-grid__text"><?= e($aboutText); ?></p>
                <p class="about-grid__text">
                    We believe every meal should feel like an occasion. Our chefs work with
                    local, farm-fresh produce to build menus that celebrate season and craft,
                    while our team welcomes you like family from the moment you arrive.
                </p>
                <ul class="about-grid__list">
                    <li><i class="fa-solid fa-check"></i> Locally sourced, farm-fresh produce</li>
                    <li><i class="fa-solid fa-check"></i> An award-winning, curated wine list</li>
                    <li><i class="fa-solid fa-check"></i> Warm, attentive hospitality</li>
                </ul>
                <div class="about-grid__actions">
                    <a class="btn btn--primary" href="<?= e(APP_URL . '/reservation.php'); ?>">Book a Table</a>
                    <a class="btn btn--outline" href="<?= e(APP_URL . '/menu.php'); ?>">Explore the Menu</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head--center">
            <span class="section-tag">Why Us</span>
            <h2 class="section-title">Numbers That Speak for Themselves</h2>
        </div>
        <div class="stats-strip">
            <?php foreach ($stats as $s): ?>
            <div class="stat-item">
                <strong><?= e($s['value']); ?><?= e($s['suffix']); ?></strong>
                <span><?= e($s['label']); ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <div class="section-head--center">
            <span class="section-tag">Visit</span>
            <h2 class="section-title">Find Us</h2>
        </div>
        <div class="info-cards">
            <div class="info-card">
                <div class="info-card__icon"><i class="fa-solid fa-location-dot"></i></div>
                <h3>Address</h3>
                <p><?= e(setting('contact_address')); ?></p>
            </div>
            <div class="info-card">
                <div class="info-card__icon"><i class="fa-regular fa-clock"></i></div>
                <h3>Opening hours</h3>
                <p><?= e(setting('opening_hours')); ?></p>
            </div>
            <div class="info-card">
                <div class="info-card__icon"><i class="fa-solid fa-phone"></i></div>
                <h3>Reservations</h3>
                <p><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', setting('contact_phone'))); ?>"><?= e(setting('contact_phone')); ?></a></p>
            </div>
        </div>
        <?php require BASE_PATH . 'includes/sections/map.php'; ?>
    </div>
</section>

<style>
.about-grid { display: grid; grid-template-columns: 1fr 1.1fr; gap: 3rem; align-items: center; }
.about-grid__media img { width: 100%; aspect-ratio: 4/5; object-fit: cover; border-radius: var(--radius, 18px); }
.about-grid__text { color: var(--ink-soft, #555); margin-bottom: 1rem; line-height: 1.7; }
.about-grid__list { list-style: none; padding: 0; margin: 0 0 1.6rem; display: grid; gap: .6rem; }
.about-grid__list li { display: flex; align-items: center; gap: .6rem; font-weight: 500; }
.about-grid__list i { color: var(--secondary, #F4A261); }
.about-grid__actions { display: flex; gap: .8rem; flex-wrap: wrap; }
.stats-strip { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.2rem; margin-top: 2.5rem; }
.stat-item { text-align: center; padding: 1.5rem; background: #fff; border: 1px solid var(--border, #ece3da); border-radius: 14px; }
.stat-item strong { display: block; font-size: 2rem; color: var(--primary); line-height: 1; }
.stat-item span { color: var(--muted); font-size: .9rem; }
.info-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.2rem; margin-bottom: 2rem; }
@media (max-width: 860px) {
    .about-grid { grid-template-columns: 1fr; }
    .stats-strip, .info-cards { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 560px) { .stats-strip, .info-cards { grid-template-columns: 1fr; } }
</style>
<?php require BASE_PATH . 'includes/footer.php'; ?>