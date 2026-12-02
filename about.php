<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'About Us — Rang Vilas, Bundi';
$pageDescription = 'Learn the story of Rang Vilas in Bundi — a heritage residence inspired by Rajasthani craft, doors, arches, and quiet belonging.';
$currentPage = 'about';

require_once __DIR__ . '/includes/header.php';
?>

<!-- ABOUT / HERO SPLIT -->
<section class="rv-page-hero-split rv-band-ivory">
    <div class="rv-container">
        <div class="rv-about-hero-grid">
            <div class="rv-about-hero-copy">
                <span class="rv-eyebrow">ABOUT US  ·  OUR STORY</span>
                <h1 class="rv-page-h1">A residence inspired by the colours of Bundi.</h1>
                <p class="rv-welcome-lead">Rang Vilas was conceived from the spirit of Bundi — a town where architecture, art, colour and everyday life remain deeply connected.</p>
                <div class="rv-hairline"></div>
                <p class="rv-body-muted">Traditional Rajasthani influences meet contemporary comfort through arches, courtyards, heritage-inspired doors, handcrafted details and quiet interiors.</p>
            </div>

            <div class="rv-about-hero-photos">
                <div class="rv-photo-frame rv-about-photo-left">
                    <img src="assets/images/story/carved-entrance-arch.jpg" alt="Carved stone entrance archway and wooden doors at Rang Vilas">
                </div>
                <div class="rv-photo-frame rv-about-photo-right d-none d-md-block">
                    <img src="assets/images/story/pink-facade-elevation.jpg" alt="Soft blush heritage elevation and jharokha windows at Rang Vilas">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT / ORIGIN & PHILOSOPHY -->
<section class="rv-about-origin-band rv-band-soft">
    <div class="rv-container">
        <div class="rv-about-origin-grid">
            <div class="rv-photo-frame rv-about-origin-photo">
                <img src="assets/images/story/staircase-turquoise.jpg" alt="Hand-painted turquoise wooden staircase railings and ceramic risers" loading="lazy">
            </div>

            <div class="rv-about-origin-copy">
                <span class="rv-eyebrow">THE ORIGIN &amp; PHILOSOPHY</span>
                <h2 class="rv-about-origin-title">Rooted in Bundi, crafted for quiet belonging.</h2>
                <p class="rv-welcome-lead" style="color: var(--text-primary);">The idea was to create a place where guests do not simply stay in a hotel, but experience the character and timeless elegance of the destination around them.</p>
                <p class="rv-body-muted">Hand-painted turquoise woodwork, patterned ceramic staircase risers, sandstone arches and intimate proportions honour Bundi’s domestic heritage while offering restorative calm across ten rooms.</p>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT / ARCHITECTURAL DETAILS -->
<section class="rv-about-craft-band rv-band-ivory">
    <div class="rv-container">
        <div class="rv-craft-header">
            <span class="rv-eyebrow">ARCHITECTURAL DETAILS</span>
            <h2 class="rv-display-heading">Doors, stone arches &amp; living craft.</h2>
        </div>

        <div class="rv-craft-grid">
            <?php foreach ($aboutCraftCards as $card): ?>
                <article class="rv-craft-card">
                    <div class="rv-photo-frame rv-craft-photo">
                        <img src="<?= e($card['image']) ?>" alt="<?= e($card['alt']) ?>" loading="lazy">
                    </div>
                    <p class="rv-body-muted"><?= e($card['caption']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ABOUT / LIVING HERITAGE STATEMENT -->
<section class="rv-statement-band">
    <img src="assets/images/story/living-heritage-texture.jpg" alt="" class="rv-statement-bg" loading="lazy" aria-hidden="true">
    <div class="rv-container">
        <div class="rv-statement-inner">
            <span class="rv-eyebrow rv-statement-eyebrow">LIVING HERITAGE</span>
            <blockquote class="rv-statement-quote">
                “Rang Vilas is not an imitation of a palace. It is an interpretation of living heritage — intimate, personal and rooted in its surroundings.”
            </blockquote>
            <div class="rv-statement-actions">
                <a href="stay.php" class="rv-btn rv-btn-ivory">EXPLORE THE 10 ROOMS</a>
                <a href="contact.php#enquiry-form" class="rv-btn rv-btn-ghost-ivory">ENQUIRE ABOUT A STAY</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
