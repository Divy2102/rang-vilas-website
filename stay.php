<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Stay — 10 Rooms & Suites at Rang Vilas, Bundi';
$pageDescription = 'Explore Superior, Deluxe, and Suites rooms at Rang Vilas Bundi. Enquire directly with our team for personal reservations.';
$currentPage = 'stay';

require_once __DIR__ . '/includes/header.php';
?>

<!-- STAY / INTRO HERO -->
<section class="rv-page-hero-split rv-band-ivory">
    <div class="rv-container">
        <div class="rv-stay-hero-grid">
            <div class="rv-stay-hero-copy">
                <span class="rv-eyebrow">STAY  ·  10 ROOMS &amp; SUITES</span>
                <h1 class="rv-page-h1 rv-page-h1-sm">10 rooms.<br>Each with a character of its own.</h1>
                <p class="rv-welcome-lead">Across ten thoughtfully designed rooms and suites, warm tones, heritage-inspired details and quiet views come together to create a stay that feels personal, unhurried and deeply connected to Bundi.</p>
                <a href="contact.php#enquiry-form" class="rv-btn rv-btn-primary rv-btn-inner">ENQUIRE ABOUT DATES</a>
            </div>

            <div class="rv-photo-frame rv-stay-hero-photo">
                <img src="assets/images/hero/slide-01-bedroom.png" alt="Turquoise canopy suite bed and seating area at Rang Vilas">
            </div>
        </div>
    </div>
</section>

<!-- STAY / ROOM CATEGORIES (01 SUPERIOR, 02 DELUXE, 03 SUITES) -->
<?php foreach ($roomTiers as $room): ?>
    <?php $isSoft = ($room['bandBg'] === 'soft'); ?>
    <section class="rv-stay-category-band <?= $isSoft ? 'rv-band-soft' : 'rv-band-ivory rv-band-white-alt' ?>" id="<?= e(strtolower($room['name'])) ?>">
        <div class="rv-container">
            <div class="rv-stay-spread<?= $room['reverseOnDesktop'] ? ' is-reversed' : '' ?>">
                <div class="rv-stay-lead-wrap">
                    <div class="rv-photo-frame rv-stay-lead-photo">
                        <img src="<?= e($room['homeImage']) ?>" alt="<?= e($room['homeImageAlt']) ?>" loading="lazy">
                    </div>
                </div>

                <div class="rv-stay-meta-wrap">
                    <div class="rv-stay-num-row">
                        <span class="rv-stay-num"><?= e($room['num']) ?></span>
                        <span class="rv-eyebrow"><?= e($room['name']) ?></span>
                    </div>
                    <div class="rv-room-divider"></div>
                    <h2 class="rv-room-headline"><?= e($room['headline']) ?></h2>
                    <p class="rv-body-muted"><?= e($room['description']) ?></p>
                    <a href="contact.php?room=<?= e(urlencode($room['queryValue'])) ?>#enquiry-form" class="rv-btn rv-btn-primary rv-btn-inner">
                        <?= e($room['cta']) ?>
                    </a>
                </div>
            </div>

            <div class="rv-stay-secondary-row">
                <?php foreach ($room['stayViews'] as $idx => $viewImg): ?>
                    <div class="rv-photo-frame rv-stay-secondary-photo">
                        <img src="<?= e($viewImg) ?>" alt="<?= e($room['name']) ?> interior view <?= e((string) ($idx + 2)) ?>" loading="lazy">
                    </div>
                <?php endforeach; ?>

                <div class="rv-stay-note-card">
                    <span class="rv-eyebrow">INCLUDED HOSPITALITY</span>
                    <p class="rv-body-muted">Calm, unhurried boutique living tailored personally by our Rang Vilas team.</p>
                </div>
            </div>
        </div>
    </section>
<?php endforeach; ?>

<!-- STAY / PERSONAL BOOKING NOTE -->
<section class="rv-personal-note-band rv-band-ivory">
    <div class="rv-container">
        <div class="rv-personal-note-flex">
            <p class="rv-personal-note-text">Enquiries are confirmed personally by our team — call <?= e($contacts['primaryPhone']) ?> or send an enquiry.</p>
            <a href="contact.php#enquiry-form" class="rv-btn rv-btn-primary rv-btn-inner">BOOK YOUR STAY</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
