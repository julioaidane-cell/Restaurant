<?php
/**
 * Gallery page — masonry layout with category filtering.
 */

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/settings.php';

$page_title = 'Gallery';
$page_meta  = ['description' => 'A look inside ' . APP_NAME . ' — dishes, dining room and events.'];
$headerActive = 'Gallery';
$body_class  = 'page-gallery';
$page_hero_title = 'Gallery';
$page_hero_tag   = 'Inside the Restaurant';
$page_hero_sub   = 'Plates, people and places — a peek behind our doors.';

$pdo = db();

$photos = $pdo->query('SELECT id, title, category, image FROM gallery WHERE status = 1 ORDER BY created_at DESC')->fetchAll();

// Distinct categories for the filter chips (preserving insertion order).
$filterCats = [];
foreach ($photos as $p) {
    if (!in_array($p['category'], $filterCats, true)) {
        $filterCats[] = $p['category'];
    }
}

$page_assets = [
    'css' => [asset('css/gallery.css')],
    'js'  => [asset('js/gallery.js')],
];

require BASE_PATH . 'includes/header.php';
require BASE_PATH . 'includes/sections/page-hero.php';
?>
<section class="section">
    <div class="container">

        <div class="gallery-filters" role="group" aria-label="Filter photos">
            <button class="gallery-filter is-active" data-filter="all">All</button>
            <?php foreach ($filterCats as $cat): ?>
            <button class="gallery-filter" data-filter="<?= e($cat); ?>"><?= e(ucfirst($cat)); ?></button>
            <?php endforeach; ?>
        </div>

        <?php if ($photos): ?>
        <div class="masonry" id="galleryGrid">
            <?php foreach ($photos as $photo): ?>
            <figure class="masonry__item" data-category="<?= e($photo['category']); ?>">
                <img src="<?= e(image_src('gallery', $photo['image'], ($photo['title'] ?: 'Gallery'))); ?>"
                     alt="<?= e($photo['title'] ?? 'Gallery photo'); ?>" loading="lazy">
                <?php if (!empty($photo['title'])): ?>
                <figcaption><?= e($photo['title']); ?></figcaption>
                <?php endif; ?>
            </figure>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <p class="section-sub">Photos are coming soon — check back shortly.</p>
        <?php endif; ?>

    </div>
</section>

<?php require BASE_PATH . 'includes/footer.php'; ?>