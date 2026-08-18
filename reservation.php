<?php
/**
 * Reservation page — book a table.
 * Validates + stores reservations into MySQL with a prepared statement.
 */

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/settings.php';

$page_title = 'Reservation';
$page_meta  = ['description' => 'Book a table at ' . APP_NAME . ' — just pick a date, time and party size.'];
$headerActive = 'Reservation';
$body_class  = 'page-reservation';
$page_hero_title = 'Reserve a Table';
$page_hero_tag   = 'Reservations';
$page_hero_sub   = 'Secure your spot for the perfect evening.';

$pdo = db();

$submitted = false;
$errors = [];
$data = [
    'customer_name' => '', 'email' => '', 'phone' => '',
    'date' => '', 'time' => '', 'guests' => '2', 'message' => '',
];

if (request_is('POST')) {
    if (!csrf_verify(post('csrf_token'))) {
        $errors[] = 'Invalid security token. Please refresh the page and try again.';
    } else {
        $data['customer_name'] = post('customer_name');
        $data['email']         = post('email');
        $data['phone']         = post('phone');
        $data['date']          = post('date');
        $data['time']          = post('time');
        $data['guests']        = post('guests');
        $data['message']       = post('message');

        // Validation
        if ($data['customer_name'] === '') {
            $errors[] = 'Your name is required.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email address is required.';
        }
        if ($data['date'] === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['date'])) {
            $errors[] = 'Please pick a valid date.';
        } elseif ($data['date'] < date('Y-m-d')) {
            $errors[] = 'The reservation date cannot be in the past.';
        }
        if ($data['time'] === '' || !preg_match('/^\d{2}:\d{2}$/', $data['time'])) {
            $errors[] = 'Please pick a valid time.';
        }
        if (!ctype_digit($data['guests']) || (int)$data['guests'] < 1 || (int)$data['guests'] > 20) {
            $errors[] = 'Guests must be between 1 and 20.';
        }

        if (!$errors) {
            $stmt = $pdo->prepare(
                'INSERT INTO reservations (customer_name, email, phone, reservation_date, reservation_time, guests, message)
                 VALUES (:n, :e, :p, :d, :t, :g, :m)'
            );
            $stmt->execute([
                'n' => $data['customer_name'], 'e' => $data['email'],
                'p' => $data['phone'] ?: null, 'd' => $data['date'],
                't' => $data['time'], 'g' => (int)$data['guests'], 'm' => $data['message'] ?: null,
            ]);
            $submitted = true;
        }
    }
}

$page_assets = [
    'css' => [asset('css/forms.css')],
];

require BASE_PATH . 'includes/header.php';
require BASE_PATH . 'includes/sections/page-hero.php';
?>
<section class="section page-form">
    <div class="container page-form__grid">

        <div class="page-form__aside">
            <div class="section-head">
                <span class="section-tag">Bookings</span>
                <h2 class="section-title">Plan Your Visit</h2>
                <p class="section-sub" style="text-align:left;max-width:none;">
                    Reserve online and we will confirm by email. Prefer to talk?
                    Call us directly and we will take care of everything.
                </p>
            </div>
            <div class="info-card">
                <div class="info-card__icon"><i class="fa-solid fa-phone"></i></div>
                <div><h3>Call us</h3><p><?= e(setting('contact_phone')); ?></p></div>
            </div>
            <div class="info-card">
                <div class="info-card__icon"><i class="fa-regular fa-clock"></i></div>
                <div><h3>Opening hours</h3><p><?= e(setting('opening_hours')); ?></p></div>
            </div>
            <div class="info-card">
                <div class="info-card__icon"><i class="fa-solid fa-location-dot"></i></div>
                <div><h3>Find us</h3><p><?= e(setting('contact_address')); ?></p></div>
            </div>
        </div>

        <div class="form-panel">
            <h2 class="form-panel__title">Book a Table</h2>
            <p class="form-panel__sub">Fill in the details below and we will do the rest.</p>

            <?php if ($submitted): ?>
                <div class="alert alert--success">
                    <strong>Thank you, <?= e($data['customer_name']); ?>!</strong> Your table for
                    <?= (int)$data['guests']; ?> on <?= e(date('D, j M Y', strtotime($data['date']))); ?> at
                    <?= e(date('g:i A', strtotime($data['time']))); ?> has been requested. We will confirm soon.
                    <p><a class="btn btn--primary" href="<?= e(APP_URL . '/index.php'); ?>">Back to Home</a></p>
                </div>
            <?php else: ?>
                <?php foreach ($errors as $err): ?>
                    <div class="alert alert--error"><?= e($err); ?></div>
                <?php endforeach; ?>

                <form method="post" action="<?= e(APP_URL . '/reservation.php'); ?>" class="form">
                    <?= csrf_field(); ?>
                    <div class="form-row">
                        <div class="field">
                            <label class="field__label" for="name">Full name *</label>
                            <input class="field__control" type="text" id="name" name="customer_name"
                                   value="<?= e($data['customer_name']); ?>" required>
                        </div>
                        <div class="field">
                            <label class="field__label" for="guests">Guests *</label>
                            <select class="field__control" id="guests" name="guests">
                                <?php for ($i = 1; $i <= 20; $i++): ?>
                                <option value="<?= $i; ?>" <?= (int)$data['guests'] === $i ? 'selected' : ''; ?>><?= $i; ?></option>
                                <?php endfor; ?>
                            </select>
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
                            <label class="field__label" for="date">Date *</label>
                            <input class="field__control" type="date" id="date" name="date"
                                   min="<?= e(date('Y-m-d')); ?>" value="<?= e($data['date']); ?>" required>
                        </div>
                        <div class="field">
                            <label class="field__label" for="time">Time *</label>
                            <input class="field__control" type="time" id="time" name="time"
                                   value="<?= e($data['time']); ?>" required>
                        </div>
                        <div class="field field--full">
                            <label class="field__label" for="message">Message (optional)</label>
                            <textarea class="field__control field__control--textarea" id="message"
                                      name="message" rows="3" placeholder="Special requests, celebrations, allergies…"><?= e($data['message']); ?></textarea>
                        </div>
                    </div>
                    <p class="form-note"><i class="fa-solid fa-shield-halved"></i> Your details are kept confidential.</p>
                    <div class="form-actions">
                        <button class="btn btn--primary btn--lg" type="submit">
                            <i class="fa-solid fa-calendar-check"></i> Request Reservation
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require BASE_PATH . 'includes/footer.php'; ?>