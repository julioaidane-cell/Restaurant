<?php
/**
 * Homepage controller.
 * Fetches every dynamic section from MySQL, then delegates rendering to the
 * reusable section partials in includes/sections/.
 */

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/settings.php';

$page_title = 'Home';
$page_meta  = ['description' => setting('site_tagline') . ' — ' . setting('contact_address') . '. Book a table online.'];
$headerActive = 'Home';
$body_class  = 'page-home';

$pdo = db();

/* ---- Newsletter (handled here, self-posting form) ---------------------- */
if (request_is('POST') && post('newsletter_email') !== '') {
    if (!csrf_verify(post('csrf_token'))) {
        flash('error', 'Invalid security token. Please try again.');
    } else {
        $email = filter_var(post('newsletter_email'), FILTER_VALIDATE_EMAIL);
        if ($email === false) {
            flash('error', 'Please enter a valid email address.');
        } else {
            $stmt = $pdo->prepare('INSERT IGNORE INTO newsletter (email) VALUES (:email)');
            $stmt->execute(['email' => $email]);
            if ($stmt->rowCount() > 0) {
                flash('success', 'Thank you! You are subscribed to our updates.');
            } else {
                flash('info', 'This email is already on our list.');
            }
        }
    }
    redirect(APP_URL . '/index.php#newsletter');
}

/* ---- Featured dishes ----------------------------------------------------- */
$featured = $pdo->query(
    "SELECT i.*, c.name AS category_name
       FROM menu_items i
       JOIN menu_categories c ON c.id = i.category_id
      WHERE i.status = 1 AND i.is_available = 1 AND i.is_featured = 1
      ORDER BY i.sort_order
      LIMIT 4"
)->fetchAll();

/* ---- Today's special ----------------------------------------------------- */
$special = $pdo->query(
    "SELECT i.*, c.name AS category_name
       FROM menu_items i
       JOIN menu_categories c ON c.id = i.category_id
      WHERE i.status = 1 AND i.is_available = 1 AND i.is_special = 1
      ORDER BY i.sort_order
      LIMIT 1"
)->fetch();

/* ---- Popular menu slider: items grouped by category ----------------------- */
$popularItems = $pdo->query(
    "SELECT i.*, c.id AS category_id, c.name AS category_name, c.slug AS category_slug
       FROM menu_items i
       JOIN menu_categories c ON c.id = i.category_id
      WHERE i.status = 1 AND i.is_available = 1 AND i.is_featured = 1
      ORDER BY c.sort_order, i.sort_order
      LIMIT 8"
)->fetchAll();

/* ---- Gallery preview ------------------------------------------------------ */
$gallery = $pdo->query(
    "SELECT id, title, category, image FROM gallery
      WHERE status = 1
      ORDER BY created_at DESC
      LIMIT 6"
)->fetchAll();

/* ---- Approved testimonials ------------------------------------------------- */
$testimonials = $pdo->query(
    "SELECT customer_name, rating, title, review
       FROM testimonials
      WHERE status = 'approved'
      ORDER BY created_at DESC
      LIMIT 5"
)->fetchAll();

$page_assets = [
    'css' => [asset('css/home.css')],
    'js'  => [asset('js/home.js')],
];

require BASE_PATH . 'includes/header.php';

require BASE_PATH . 'includes/sections/hero.php';
require BASE_PATH . 'includes/sections/featured-dishes.php';
require BASE_PATH . 'includes/sections/todays-special.php';
require BASE_PATH . 'includes/sections/about-preview.php';
require BASE_PATH . 'includes/sections/why-choose-us.php';
require BASE_PATH . 'includes/sections/popular-menu.php';
require BASE_PATH . 'includes/sections/gallery-preview.php';
require BASE_PATH . 'includes/sections/testimonials.php';
require BASE_PATH . 'includes/sections/reservation-cta.php';
require BASE_PATH . 'includes/sections/newsletter.php';
require BASE_PATH . 'includes/sections/map.php';

require BASE_PATH . 'includes/footer.php';