<?php
/**
 * Events page — list current & upcoming events with a booking call-to-action.
 */

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/settings.php';

$page_title = 'Events';
$page_meta  = ['description' => 'Special dining events at ' . APP_NAME . ' — tasting menus, live music and more.'];
$headerActive = 'Contact';
$body_class  = 'page-events';
$page_hero_title = 'Upcoming Events';
$page_hero_tag   = 'Something Special';
$page_hero_sub   = 'Join us for curated evenings — from tastings to live music.';

$pdo = db();

$events = $pdo->query(
    'SELECT * FROM events WHERE status = 1 ORDER BY event_date ASC'
)->fetchAll();

$page_assets = ['css' => [asset('css/events.css')]];

require BASE_PATH . 'includes/header.php';
require BASE_PATH . 'includes/sections/page-hero.php';
?>
<section class="section">
    <div class="container">

        <?php if ($events): ?>
        <div class="event-grid">
            <?php foreach ($events as $ev): ?>
            <article class="event-card">
                <div class="event-card__media">
                    <img src="<?= e(image_src('gallery', ($ev['image'] ?: null), $ev['title'])); ?>"
                         alt="<?= e($ev['title']); ?>" loading="lazy">
                    <?php if (!empty($ev['event_date'])): ?>
                    <div class="event-card__date">
                        <span><?= e(date('M', strtotime($ev['event_date']))); ?></span>
                        <strong><?= e(date('j', strtotime($ev['event_date']))); ?></strong>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="event-card__body">
                    <h2 class="event-card__title"><?= e($ev['title']); ?></h2>
                    <p class="event-card__desc"><?= e($ev['description']); ?></p>
                    <ul class="event-card__meta">
                        <?php if (!empty($ev['event_date'])): ?>
                        <li><i class="fa-regular fa-calendar"></i> <?= e(date('l, j F Y', strtotime($ev['event_date']))); ?></li>
                        <?php endif; ?>
                        <?php if (!empty($ev['start_time'])): ?>
                        <li><i class="fa-regular fa-clock"></i> <?= e(date('g:i A', strtotime($ev['start_time']))); ?><?= !empty($ev['end_time']) ? ' – ' . e(date('g:i A', strtotime($ev['end_time']))) : ''; ?></li>
                        <?php endif; ?>
                        <?php if (!empty($ev['location'])): ?>
                        <li><i class="fa-solid fa-location-dot"></i> <?= e($ev['location']); ?></li>
                        <?php endif; ?>
                        <?php if (!empty($ev['price'])): ?>
                        <li><i class="fa-solid fa-tag"></i> <?= e(money($ev['price'])); ?> per person</li>
                        <?php endif; ?>
                    </ul>
                    <a class="btn btn--primary btn--sm" href="<?= e(APP_URL . '/reservation.php'); ?>">
                        <i class="fa-solid fa-ticket"></i> Reserve a Seat
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <p class="section-sub">No upcoming events are scheduled right now — check back soon.</p>
        <?php endif; ?>

    </div>
</section>

<?php require BASE_PATH . 'includes/footer.php'; ?>