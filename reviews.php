<?php
/**
 * Reviews page — submit a testimonial (waiting on admin approval) and browse
 * the approved ones.
 */

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/settings.php';

$page_title = 'Reviews';
$page_meta  = ['description' => 'Read what guests say about ' . APP_NAME . ' and leave your own review.'];
$headerActive = 'Contact'; // no dedicated nav slot; reviews reached from home CTA
$body_class  = 'page-reviews';
$page_hero_title = 'Guest Reviews';
$page_hero_tag   = 'Word of Mouth';
$page_hero_sub   = 'Share your experience with us — your review helps others and us alike.';

$pdo = db();

$submitted = false;
$errors = [];
$data = ['customer_name' => '', 'email' => '', 'rating' => 5, 'title' => '', 'review' => ''];

if (request_is('POST')) {
    if (!csrf_verify(post('csrf_token'))) {
        $errors[] = 'Invalid security token. Please refresh and try again.';
    } else {
        $data['customer_name'] = post('customer_name');
        $data['email']         = post('email');
        $data['rating']        = (int)post('rating');
        $data['title']         = post('title');
        $data['review']        = post('review');

        if ($data['customer_name'] === '') {
            $errors[] = 'Your name is required.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email is required.';
        }
        if ($data['rating'] < 1 || $data['rating'] > 5) {
            $errors[] = 'Please choose a rating from 1 to 5.';
        }
        if (mb_strlen($data['review']) < 10) {
            $errors[] = 'Your review should be at least 10 characters.';
        }

        if (!$errors) {
            $stmt = $pdo->prepare(
                'INSERT INTO testimonials (customer_name, email, rating, title, review, status)
                 VALUES (:n, :e, :r, :t, :rev, "pending")'
            );
            $stmt->execute([
                'n' => $data['customer_name'], 'e' => $data['email'],
                'r' => $data['rating'], 't' => $data['title'] ?: null, 'rev' => $data['review'],
            ]);
            $submitted = true;
        }
    }
}

$testimonials = $pdo->query(
    "SELECT customer_name, rating, title, review FROM testimonials WHERE status = 'approved' ORDER BY created_at DESC"
)->fetchAll();

$page_assets = ['css' => [asset('css/forms.css')]];

require BASE_PATH . 'includes/header.php';
require BASE_PATH . 'includes/sections/page-hero.php';
?>
<section class="section">
    <div class="container">

        <?php if ($testimonials): ?>
        <div class="section-head--center" style="margin-bottom:2rem;">
            <span class="section-tag">What Guests Say</span>
            <h2 class="section-title">Loved by Our Guests</h2>
        </div>
        <div class="testimonial-grid">
            <?php foreach ($testimonials as $t): ?>
            <figure class="testimonial-card">
                <div class="testimonial-card__stars" aria-label="<?= (int)$t['rating']; ?> out of 5">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="fa-solid fa-star<?= $i <= (int)$t['rating'] ? '' : '-o'; ?>"></i>
                    <?php endfor; ?>
                </div>
                <blockquote>“<?= e($t['review']); ?>”</blockquote>
                <?php if (!empty($t['title'])): ?>
                <figcaption class="testimonial-card__title"><?= e($t['title']); ?></figcaption>
                <?php endif; ?>
                <div class="testimonial-card__author"><?= e($t['customer_name']); ?></div>
            </figure>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="section-head--center" style="margin-top:3rem;">
            <span class="section-tag">Have Your Say</span>
            <h2 class="section-title">Write a Review</h2>
            <p class="section-sub">Your review will appear here once we approve it.</p>
        </div>

        <div class="review-form">
            <?php if ($submitted): ?>
                <div class="alert alert--success">
                    <strong>Thank you!</strong> Your review was submitted and will be published once approved.
                </div>
            <?php else: ?>
                <?php foreach ($errors as $err): ?>
                    <div class="alert alert--error"><?= e($err); ?></div>
                <?php endforeach; ?>

                <form method="post" action="<?= e(APP_URL . '/reviews.php'); ?>" class="form">
                    <?= csrf_field(); ?>
                    <div class="form-row">
                        <div class="field">
                            <label class="field__label" for="rname">Name *</label>
                            <input class="field__control" type="text" id="rname" name="customer_name"
                                   value="<?= e($data['customer_name']); ?>" required>
                        </div>
                        <div class="field">
                            <label class="field__label" for="remail">Email *</label>
                            <input class="field__control" type="email" id="remail" name="email"
                                   value="<?= e($data['email']); ?>" required>
                        </div>
                        <div class="field">
                            <label class="field__label">Rating *</label>
                            <div class="star-picker">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input type="radio" id="star<?= $i; ?>" name="rating"
                                       value="<?= $i; ?>" <?= $data['rating'] === $i ? 'checked' : ''; ?>>
                                <label for="star<?= $i; ?>" title="<?= $i; ?> stars"><i class="fa-solid fa-star"></i></label>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <div class="field">
                            <label class="field__label" for="title">Review title (optional)</label>
                            <input class="field__control" type="text" id="title" name="title"
                                   value="<?= e($data['title']); ?>">
                        </div>
                        <div class="field field--full">
                            <label class="field__label" for="review">Your review *</label>
                            <textarea class="field__control field__control--textarea" id="review"
                                      name="review" rows="5"><?= e($data['review']); ?></textarea>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button class="btn btn--primary btn--lg" type="submit">Submit Review</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>

    </div>
</section>

<?php require BASE_PATH . 'includes/footer.php'; ?>