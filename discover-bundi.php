<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Discover Bundi — Nearby Heritage & Landmarks | Rang Vilas';
$pageDescription = 'Seven places within easy reach of Rang Vilas in Bundi — from Taragarh Fort and Chitrashala to Raniji Ki Baori and Nawal Sagar.';
$currentPage = 'discover-bundi';

require_once __DIR__ . '/includes/header.php';
?>

<!-- DISCOVER BUNDI / HERO SPLIT -->
<section class="rv-page-hero-split rv-band-ivory">
    <div class="rv-container">
        <div class="rv-bundi-hero-grid">
            <div class="rv-about-hero-copy">
                <span class="rv-eyebrow">DISCOVER BUNDI</span>
                <h1 class="rv-page-h1">A town painted in stories.</h1>
                <p class="rv-welcome-lead">Blue houses beneath ancient fortifications. Palace walls alive with miniature paintings. Stepwells carved deep into stone. Quiet lakes reflecting centuries of history.</p>
                <p class="rv-bundi-quote-inline">Bundi reveals its beauty in layers; one lane, one doorway, one story at a time.</p>
            </div>

            <div class="rv-bundi-duo">
                <div class="rv-photo-frame rv-bundi-photo-tall">
                    <img src="assets/images/bundi/arch-overlooking-bundi.jpg" alt="Scalloped sandstone arch looking out toward Bundi and hills">
                </div>
                <div class="rv-photo-frame rv-bundi-photo-short d-none d-sm-block">
                    <img src="assets/images/bundi/rooftop-chai-portrait.jpg" alt="Morning tea poured overlooking the hills of Bundi">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- DISCOVER BUNDI / SEVEN RECOMMENDED ATTRACTIONS -->
<section class="rv-bundi-guide-band rv-band-soft" id="seven-landmarks">
    <div class="rv-container">
        <span class="rv-eyebrow">AROUND THE TOWN  ·  PROXIMITY &amp; LANDMARKS</span>
        <h2 class="rv-display-heading mt-3" style="max-width: 780px;">Seven places within easy reach of Rang Vilas.</h2>

        <div class="rv-bundi-guide-list">
            <?php foreach ($bundiDestinations as $dest): ?>
                <article class="rv-guide-row" id="dest-<?= e($dest['num']) ?>">
                    <div class="rv-guide-left">
                        <span class="rv-guide-num"><?= e($dest['num']) ?></span>
                        <div>
                            <h3 class="rv-guide-title"><?= e($dest['title']) ?></h3>
                            <span class="rv-guide-tagline"><?= e($dest['tagline']) ?></span>
                        </div>
                    </div>
                    <p class="rv-body-muted"><?= e($dest['description']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- DISCOVER BUNDI / PLAN YOUR STAY CTA -->
<section class="rv-ruby-cta-band">
    <div class="rv-container">
        <div class="rv-ruby-cta-flex">
            <p class="rv-ruby-cta-text">Explore Bundi at an unhurried pace from Rang Vilas — steps away from Nawal Sagar.</p>
            <a href="contact.php#enquiry-form" class="rv-btn rv-btn-ivory">PLAN YOUR STAY</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
