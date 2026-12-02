<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Rang Vilas — Living Heritage Residence in Bundi, Rajasthan';
$pageDescription = 'Rang Vilas is a 10-room heritage residence in Bundi, Rajasthan offering Superior, Deluxe, and Suites stays inspired by Rajasthani craft.';
$currentPage = 'home';

require_once __DIR__ . '/includes/header.php';
?>

<!-- SECTION 01 & 02 — HERO 7-SLIDE SLIDER (V2.6 EXACT ORDER 01 -> 07) -->
<section class="rv-hero" id="rvHeroSlider" aria-roledescription="carousel" aria-label="Rang Vilas highlights" tabindex="0">
    <div class="rv-hero-slides">
        <?php foreach ($heroSlides as $idx => $slide): ?>
            <article class="rv-hero-slide<?= $idx === 0 ? ' is-active' : '' ?>"
                     data-slide="<?= e((string) $idx) ?>"
                     data-num="<?= e($slide['num']) ?>"
                     data-theme="<?= e($slide['theme']) ?>"
                     data-control-scheme="<?= e($slide['controlScheme']) ?>"
                     data-dot-active="<?= e($slide['dotActive']) ?>"
                     data-dot-idle="<?= e($slide['dotIdle']) ?>"
                     aria-hidden="<?= $idx === 0 ? 'false' : 'true' ?>">
                <img src="<?= e($slide['image']) ?>"
                     alt="<?= e($slide['alt']) ?>"
                     class="rv-hero-img"
                     style="object-position: <?= e($slide['imagePosition']) ?>;"
                     <?= $idx > 0 ? 'loading="lazy"' : '' ?>>
                <div class="rv-hero-scrim" aria-hidden="true"></div>
                <div class="rv-hero-content-wrap">
                    <div class="rv-hero-copy rv-hero-copy--<?= e($slide['layout']) ?>">
                        <div class="rv-hero-rule" style="background-color: <?= e($slide['ruleColor']) ?>;"></div>
                        <h1 class="rv-hero-headline" style="color: <?= e($slide['textColor']) ?>;">
                            <?= nl2br(e($slide['headline'])) ?>
                        </h1>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="rv-hero-controls-layer">
        <div class="rv-hero-controls" data-scheme="light">
            <div class="rv-hero-controls-top">
                <div class="rv-hero-counter" aria-live="polite">
                    <span class="rv-counter-active">01</span>
                    <span class="rv-counter-total">/ 07</span>
                </div>
                <div class="rv-hero-arrows">
                    <button type="button" class="rv-arrow-btn" data-hero-prev aria-label="Previous slide">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M10 3.5L5.5 8L10 12.5" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <button type="button" class="rv-arrow-btn" data-hero-next aria-label="Next slide">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M6 3.5L10.5 8L6 12.5" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="rv-hero-dots" role="tablist" aria-label="Choose a hero slide">
                <?php foreach ($heroSlides as $idx => $slide): ?>
                    <button type="button"
                            class="rv-hero-dot<?= $idx === 0 ? ' is-active' : '' ?>"
                            data-slide-index="<?= e((string) $idx) ?>"
                            role="tab"
                            aria-label="Slide <?= e($slide['num']) ?>"
                            aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 03 — OUR STORY -->
<section class="rv-home-story rv-band-ivory" id="our-story">
    <div class="rv-container">
        <div class="rv-story-grid">
            <div class="rv-story-left">
                <span class="rv-eyebrow">OUR STORY</span>
                <h2 class="rv-display-heading">A residence inspired by the colours of Bundi.</h2>

                <div class="rv-story-stair-wrap d-none d-lg-block">
                    <div class="rv-photo-frame rv-story-stair-photo">
                        <img src="assets/images/story/staircase-turquoise.jpg" alt="Hand-painted woodwork and ceramic risers inside the residence" loading="lazy">
                    </div>
                    <p class="rv-caption">Hand-painted woodwork and ceramic risers inside the residence.</p>
                </div>
            </div>

            <div class="rv-story-right">
                <div class="rv-photo-frame rv-story-main-photo">
                    <img src="assets/images/story/door-06-archway.jpg" alt="Sage-green painted heritage door beneath scalloped stone arch at Rang Vilas" loading="lazy">
                </div>

                <div class="rv-story-copy-col">
                    <p class="rv-body-copy">Rang Vilas was conceived from the spirit of Bundi — a town where architecture, art, colour and everyday life remain deeply connected.</p>
                    <p class="rv-body-copy">The idea was to create a place where guests do not simply stay in a hotel, but experience the character and timeless elegance of the destination around them.</p>
                    <p class="rv-body-copy">Traditional Rajasthani influences meet contemporary comfort through arches, courtyards, heritage-inspired doors, handcrafted details, warm textures and carefully considered interiors.</p>
                    <blockquote class="rv-story-quote">
                        Rang Vilas is not an imitation of a palace.<br>
                        It is an interpretation of living heritage — intimate, personal and rooted in its surroundings.
                    </blockquote>
                </div>

                <!-- Mobile Staircase Accent (mirrors V2.6 Home Mobile order) -->
                <div class="rv-story-stair-wrap d-block d-lg-none">
                    <div class="rv-photo-frame rv-story-stair-photo">
                        <img src="assets/images/story/staircase-turquoise.jpg" alt="Hand-painted stairwell inside the residence" loading="lazy">
                    </div>
                    <p class="rv-caption">Hand-painted stairwell inside the residence.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 04 — THE ROOMS -->
<section class="rv-rooms-intro-band rv-band-soft" id="rooms">
    <div class="rv-container">
        <div class="rv-rooms-banner">
            <span class="rv-rooms-banner-eyebrow">10 ROOMS  ·  SUPERIOR  ·  DELUXE  ·  SUITES</span>
            <h2 class="rv-rooms-banner-title">10 rooms. Each with a character of its own.</h2>
        </div>

        <div class="rv-detail-strip">
            <?php foreach ($roomDetailStrip as $detail): ?>
                <div class="rv-photo-frame rv-detail-strip-card<?= !empty($detail['mobileCurve']) ? ' has-mobile-curve' : '' ?>">
                    <img src="<?= e($detail['image']) ?>" alt="<?= e($detail['alt']) ?>" loading="lazy">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php foreach ($roomTiers as $room): ?>
    <section class="rv-room-showcase-band <?= $room['bandBg'] === 'soft' ? 'rv-band-soft' : 'rv-band-ivory' ?>">
        <div class="rv-container">
            <div class="rv-room-showcase-grid<?= $room['reverseOnDesktop'] ? ' is-reversed' : '' ?>">
                <div class="rv-room-media-col">
                    <div class="rv-photo-frame rv-room-lead-photo">
                        <img src="<?= e($room['homeImage']) ?>" alt="<?= e($room['homeImageAlt']) ?>" loading="lazy">
                    </div>
                </div>

                <div class="rv-room-meta-col">
                    <div class="rv-room-meta-head">
                        <span class="rv-room-num"><?= e($room['num']) ?></span>
                        <span class="rv-room-tier-label"><?= e($room['name']) ?></span>
                    </div>
                    <div class="rv-room-divider"></div>
                    <h3 class="rv-room-headline"><?= e($room['headline']) ?></h3>
                    <p class="rv-body-muted"><?= e($room['description']) ?></p>
                    <div>
                        <a href="contact.php?room=<?= e(urlencode($room['queryValue'])) ?>#enquiry-form" class="rv-btn rv-btn-primary">
                            <?= e($room['cta']) ?>
                        </a>
                    </div>

                    <div class="rv-room-inset-row">
                        <div class="rv-photo-frame rv-room-inset-photo">
                            <img src="<?= e($room['homeInset']) ?>" alt="<?= e($room['homeInsetCaption']) ?>" loading="lazy">
                        </div>
                        <p class="rv-caption"><?= e($room['homeInsetCaption']) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endforeach; ?>

<!-- SECTION 05 — THE COURTYARD -->
<section class="rv-courtyard-band" id="courtyard">
    <img src="assets/images/hero/slide-03-courtyard.jpg" alt="Open-air courtyard framed by arches at Rang Vilas" class="rv-courtyard-bg" loading="lazy">
    <div class="rv-courtyard-overlay" aria-hidden="true"></div>
    <div class="rv-container rv-courtyard-inner">
        <div class="rv-courtyard-copy">
            <span class="rv-eyebrow">THE COURTYARD</span>
            <p class="rv-courtyard-text">Framed by arches and open to the sky, the courtyard carries forward a way of living deeply rooted in Rajasthan.</p>
        </div>
    </div>
</section>

<!-- SECTION 06 — AROUND THE TOWN -->
<section class="rv-around-town rv-band-ivory" id="around-town">
    <div class="rv-container">
        <div class="rv-town-trio-grid">
            <div class="rv-town-copy-col">
                <span class="rv-eyebrow">AROUND THE TOWN</span>
                <h2 class="rv-display-heading">Seven ways to<br>meet Bundi.</h2>
                <p class="rv-town-subtitle">Forts, painted chitrashalas, carved stepwells and quiet lakes — each within easy reach of Rang Vilas.</p>
                <p class="rv-caption">Editorial views from the residence’s scalloped arches and rooftop terrace looking toward Bundi’s Aravalli hills.</p>
            </div>

            <div class="rv-town-mosaic">
                <div class="rv-photo-frame rv-mosaic-tall">
                    <img src="assets/images/bundi/scalloped-arch-hills.jpg" alt="Scalloped sandstone arch overlooking Bundi hills" loading="lazy">
                </div>
                <div class="rv-photo-frame rv-mosaic-wide">
                    <img src="assets/images/bundi/scalloped-stone-veranda.jpg" alt="Scalloped stone veranda at Rang Vilas" loading="lazy">
                </div>
                <div class="rv-photo-frame rv-mosaic-sq1">
                    <img src="assets/images/bundi/arch-overlooking-bundi.jpg" alt="Archway framing green hillsides in Bundi" loading="lazy">
                </div>
                <div class="rv-photo-frame rv-mosaic-sq2">
                    <img src="assets/images/bundi/rooftop-chai-landscape.jpg" alt="Morning tea served on rooftop overlooking Aravalli hills" loading="lazy">
                </div>
            </div>
        </div>

        <div class="rv-seven-index-wrap">
            <div class="rv-hairline"></div>
            <div class="rv-seven-grid">
                <?php foreach ($bundiDestinations as $dest): ?>
                    <a href="discover-bundi.php#dest-<?= e($dest['num']) ?>" class="rv-seven-item">
                        <span class="rv-seven-num"><?= e($dest['num']) ?></span>
                        <span class="rv-seven-title"><?= e($dest['shortTitle']) ?></span>
                        <span class="rv-seven-tag"><?= e($dest['shortTag']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="rv-hairline"></div>
        </div>
    </div>
</section>

<!-- SECTION 07 — DISCOVER BUNDI & WELCOME RITUAL -->
<section class="rv-welcome-band rv-band-soft" id="discover-welcome">
    <div class="rv-container">
        <div class="rv-welcome-grid">
            <div class="rv-welcome-copy">
                <span class="rv-eyebrow">DISCOVER BUNDI</span>
                <h2 class="rv-display-heading-lg">Discover Bundi</h2>
                <p class="rv-welcome-tagline">A town painted in stories.</p>
                <p class="rv-body-muted">Blue houses beneath ancient fortifications. Palace walls alive with miniature paintings. Stepwells carved deep into stone. Quiet lakes reflecting centuries of history.</p>
                <p class="rv-welcome-lead">Bundi reveals its beauty in layers; one lane, one doorway, one story at a time.</p>
            </div>

            <div class="rv-welcome-overlap">
                <div class="rv-photo-frame rv-welcome-photo-bg">
                    <img src="assets/images/experience/candlelit-evening-terrace.jpg" alt="Evening candlelit lantern table overlooking Bundi" loading="lazy">
                </div>
                <div class="rv-welcome-photo-fg-wrap">
                    <div class="rv-photo-frame rv-welcome-photo-fg">
                        <img src="assets/images/experience/floral-brass-urlis.jpg" alt="Traditional floral welcome with brass urlis at Rang Vilas" loading="lazy">
                    </div>
                    <p class="rv-caption">A traditional floral welcome at Rang Vilas.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 08 — RESERVATIONS ATELIER -->
<section class="rv-reservations-band rv-band-ivory" id="reservations">
    <div class="rv-container">
        <div class="rv-reservations-grid">
            <div class="rv-reservations-left">
                <span class="rv-eyebrow">PERSONAL RESERVATIONS</span>
                <h2 class="rv-display-heading">Begin your stay<br>in Bundi.</h2>

                <div class="rv-photo-frame rv-arrival-photo">
                    <img src="assets/images/hero/slide-07-gypsy-arrival.jpg" alt="Rang Vilas entrance archway and safari jeep in Bundi" loading="lazy">
                </div>

                <p class="rv-body-muted"><?= e($contacts['policyNote']) ?></p>

                <div class="rv-contact-direct-lines">
                    <div class="rv-contact-phones">
                        <?php foreach ($contacts['phones'] as $idx => $phone): ?>
                            <a href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>"><?= e($phone) ?></a><?= $idx < count($contacts['phones']) - 1 ? '  ·  ' : '' ?>
                        <?php endforeach; ?>
                    </div>
                    <div class="rv-contact-emails">
                        <a href="mailto:<?= e($contacts['email']) ?>"><?= e($contacts['email']) ?></a>
                        <span>  ·  </span>
                        <a href="contact.php"><?= e($contacts['websiteLabel']) ?></a>
                    </div>
                </div>
            </div>

            <div>
                <?php
                $formVariant = 'home';
                $selectedRoom = 'Not Sure';
                $returnTo = 'index.php#enquiry-form';
                include __DIR__ . '/includes/enquiry-form.php';
                ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
