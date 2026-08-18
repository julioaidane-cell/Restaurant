<?php
/**
 * Contact page — stores messages into the `messages` table.
 */

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/settings.php';

$page_title = 'Contact';
$page_meta  = ['description' => 'Get in touch with ' . APP_NAME . ' — reservations, events and general enquiries.'];
$headerActive = 'Contact';
$body_class  = 'page-contact';
$page_hero_title = 'Contact Us';
$page_hero_tag   = 'Get in Touch';
$page_hero_sub   = 'Questions, feedback or a large booking — we would love to hear from you.';

$pdo = db();

$submitted = false;
$errors = [];
$data = ['name' => '', 'email' => '', 'phone' => '', 'subject' => '', 'message' => ''];

if (request_is('POST')) {
    if (!csrf_verify(post('csrf_token'))) {
        $errors[] = 'Invalid security token. Please refresh the page and try again.';
    } else {
        $data['name']    = post('name');
        $data['email']   = post('email');
        $data['phone']   = post('phone');
        $data['subject'] = post('subject');
        $data['message'] = post('message');

        if ($data['name'] === '') {
            $errors[] = 'Your name is required.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email is required.';
        }
        if ($data['subject'] === '') {
            $errors[] = 'A subject is required.';
        }
        if (mb_strlen($data['message']) < 10) {
            $errors[] = 'Please write a message of at least 10 characters.';
        }

        if (!$errors) {
            $stmt = $pdo->prepare(
                'INSERT INTO messages (name, email, phone, subject, message) VALUES (:n, :e, :p, :s, :m)'
            );
            $stmt->execute([
                'n' => $data['name'], 'e' => $data['email'], 'p' => $data['phone'] ?: null,
                's' => $data['subject'], 'm' => $data['message'],
            ]);
            $submitted = true;
        }
    }
}

$page_assets = ['css' => [asset('css/forms.css')]];

require BASE_PATH . 'includes/header.php';
require BASE_PATH . 'includes/sections/page-hero.php';
?>
<section class="section page-form">
    <div class="container page-form__grid">

        <div class="page-form__aside">
            <div class="section-head">
                <span class="section-tag">Say Hello</span>
                <h2 class="section-title">We Would Love to Hear from You</h2>
            </div>
            <div class="info-card">
                <div class="info-card__icon"><i class="fa-solid fa-phone"></i></div>
                <div><h3>Call us</h3><p><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', setting('contact_phone'))); ?>"><?= e(setting('contact_phone')); ?></a></p></div>
            </div>
            <div class="info-card">
                <div class="info-card__icon"><i class="fa-solid fa-envelope"></i></div>
                <div><h3>Email us</h3><p><a href="mailto:<?= e(setting('contact_email')); ?>"><?= e(setting('contact_email')); ?></a></p></div>
            </div>
            <div class="info-card">
                <div class="info-card__icon"><i class="fa-solid fa-location-dot"></i></div>
                <div><h3>Visit us</h3><p><?= e(setting('contact_address')); ?></p></div>
            </div>
        </div>

        <div class="form-panel">
            <h2 class="form-panel__title">Send a Message</h2>
            <p class="form-panel__sub">We aim to reply within one business day.</p>

            <?php if ($submitted): ?>
                <div class="alert alert--success">
                    <strong>Message sent!</strong> Thank you, <?= e($data['name']); ?>. We will get back to you shortly.
                </div>
                <a class="btn btn--primary" href="<?= e(APP_URL . '/index.php'); ?>">Back to Home</a>
            <?php else: ?>
                <?php foreach ($errors as $err): ?>
                    <div class="alert alert--error"><?= e($err); ?></div>
                <?php endforeach; ?>

                <form method="post" action="<?= e(APP_URL . '/contact.php'); ?>" class="form">
                    <?= csrf_field(); ?>
                    <div class="form-row">
                        <div class="field">
                            <label class="field__label" for="name">Name *</label>
                            <input class="field__control" type="text" id="name" name="name"
                                   value="<?= e($data['name']); ?>" required>
                        </div>
                        <div class="field">
                            <label class="field__label" for="email">Email *</label>
                            <input class="field__control" type="email" id="email" name="email"
                                   value="<?= e($data['email']); ?>" required>
                        </div>
                        <div class="field">
                            <label class="field__label" for="phone">Phone</label>
                            <input class="field__control" type="tel" id="phone" name="phone"
                                   value="<?= e($data['phone']); ?>">
                        </div>
                        <div class="field">
                            <label class="field__label" for="subject">Subject *</label>
                            <input class="field__control" type="text" id="subject" name="subject"
                                   value="<?= e($data['subject']); ?>" required>
                        </div>
                        <div class="field field--full">
                            <label class="field__label" for="message">Message *</label>
                            <textarea class="field__control field__control--textarea" id="message"
                                      name="message" rows="6"><?= e($data['message']); ?></textarea>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button class="btn btn--primary btn--lg" type="submit">
                            <i class="fa-solid fa-paper-plane"></i> Send Message
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require BASE_PATH . 'includes/footer.php'; ?>