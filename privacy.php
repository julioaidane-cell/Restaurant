<?php
/**
 * Privacy Policy page.
 */

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/settings.php';

$page_title = 'Privacy Policy';
$page_meta  = ['description' => 'How ' . APP_NAME . ' collects, uses and protects your personal information.'];
$headerActive = 'Home';
$body_class  = 'page-legal';
$page_hero_title = 'Privacy Policy';
$page_hero_tag   = 'Your Data';
$page_hero_sub   = 'We take your privacy seriously. Here is what you should know.';

require BASE_PATH . 'includes/header.php';
require BASE_PATH . 'includes/sections/page-hero.php';
?>
<section class="section">
    <div class="container container--narrow">
        <article class="legal">
            <p class="legal__updated">Last updated: <?= e(date('F j, Y')); ?></p>

            <h2>Information We Collect</h2>
            <p>
                When you book a reservation, contact us, or subscribe to our newsletter we collect
                only the details you choose to share — typically your name, email address, phone
                number and any message you send. We never require more information than is needed
                for the service you are requesting.
            </p>

            <h2>How We Use Your Information</h2>
            <ul>
                <li>To confirm and manage your reservations.</li>
                <li>To respond to your enquiries and messages.</li>
                <li>To send the newsletter you have explicitly subscribed to.</li>
                <li>To improve our website and the quality of our service.</li>
            </ul>
            <p>We do not sell, rent or trade your personal information to third parties.</p>

            <h2>Cookies &amp; Analytics</h2>
            <p>
                We use a session cookie solely to keep you logged into the admin area and to protect
                our online forms. We do not use advertising cookies or third-party tracking pixels.
            </p>

            <h2>Data Storage &amp; Security</h2>
            <p>
                Your information is stored securely in our database. Passwords are hashed, forms are
                protected against common web attacks, and only authorised staff can access your data.
            </p>

            <h2>Your Rights</h2>
            <p>
                You may request a copy of the personal data we hold about you, ask us to correct it,
                or request its deletion at any time by contacting us. Subscribers can unsubscribe
                through our newsletter list at any time.
            </p>

            <h2>Contact</h2>
            <p>
                Questions about this policy? Reach us at
                <a href="mailto:<?= e(setting('contact_email')); ?>"><?= e(setting('contact_email')); ?></a>
                or call <?= e(setting('contact_phone')); ?>.
            </p>
        </article>
    </div>
</section>

<style>
.container--narrow { max-width: 760px; }
.legal h2 { margin-top: 2rem; color: var(--ink, #2C3E50); }
.legal ul { padding-left: 1.3rem; line-height: 1.8; }
.legal p { line-height: 1.8; color: var(--ink-soft, #555); }
.legal__updated { color: var(--muted, #888); font-size: .9rem; }
</style>
<?php require BASE_PATH . 'includes/footer.php'; ?>