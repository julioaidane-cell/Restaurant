<?php
/**
 * Terms & Conditions page.
 */

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/settings.php';

$page_title = 'Terms & Conditions';
$page_meta  = ['description' => 'The terms and conditions for using ' . APP_NAME . ' and its services.'];
$headerActive = 'Home';
$body_class  = 'page-legal';
$page_hero_title = 'Terms & Conditions';
$page_hero_tag   = 'Good to Know';
$page_hero_sub   = 'The fine print, kept simple.';

require BASE_PATH . 'includes/header.php';
require BASE_PATH . 'includes/sections/page-hero.php';
?>
<section class="section">
    <div class="container container--narrow">
        <article class="legal">
            <p class="legal__updated">Last updated: <?= e(date('F j, Y')); ?></p>

            <h2>Reservations</h2>
            <p>
                A reservation is a request and is subject to availability. We will do our best to
                honour it and confirm the details you provide. For groups or large parties we may
                ask you to call us directly to help us prepare.
            </p>

            <h2>No-Shows &amp; Changes</h2>
            <p>
                If your plans change, please let us know in advance. Repeated no-shows may affect
                future booking availability. For specially-priced events, we may require prepayment
                and a cancellation notice period.
            </p>

            <h2>Bookings &amp; Cancellations for Events</h2>
            <p>
                Tickets or seats for special events are limited. Cancellation terms for events are
                stated on the booking confirmation; take-up of these is subject to those terms.
            </p>

            <h2>Dietary &amp; Allergies</h2>
            <p>
                Please inform us of any allergies or dietary requirements when booking or ordering.
                While we take care with cross-contamination, we cannot guarantee a completely
                allergen-free kitchen.
            </p>

            <h2>Website Use</h2>
            <p>
                Content on this website is provided for information about our restaurant and
                services. You may not misuse the website or attempt to access restricted areas of it.
            </p>

            <h2>Limitation of Liability</h2>
            <p>
                To the fullest extent permitted by law, <?= e(APP_NAME); ?> is not liable for any
                indirect or consequential loss arising from your use of this website or our services.
            </p>

            <h2>Contact</h2>
            <p>
                Questions about these terms? Contact us at
                <a href="mailto:<?= e(setting('contact_email')); ?>"><?= e(setting('contact_email')); ?></a>
                or call <?= e(setting('contact_phone')); ?>.
            </p>
        </article>
    </div>
</section>
<?php require BASE_PATH . 'includes/footer.php'; ?>