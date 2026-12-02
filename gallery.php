<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Gallery — Curated Photography of Rang Vilas, Bundi';
$pageDescription = 'Through the doors and courtyards of Rang Vilas — explore architecture, rooms, courtyard spaces, craft details, and Bundi experiences.';
$currentPage = 'gallery';

require_once __DIR__ . '/includes/header.php';
?>

<!-- GALLERY / INTRO & FILTER PILLS -->
<section class="rv-gallery-intro rv-band-ivory">
    <div class="rv-container">
        <span class="rv-eyebrow">GALLERY  ·  CURATED PHOTOGRAPHY</span>
        <h1 class="rv-gallery-title">Through the doors and courtyards of Rang Vilas.</h1>

        <div class="rv-filter-pills" role="group" aria-label="Filter gallery by category">
            <button type="button" class="rv-filter-pill is-active" data-filter="all" aria-pressed="true">All</button>
            <?php foreach ($galleryGroups as $group): ?>
                <button type="button"
                        class="rv-filter-pill"
                        data-filter="<?= e($group['id']) ?>"
                        aria-pressed="false">
                    <?= e($group['filterLabel'] ?? $group['title']) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- GALLERY GROUPS 01 -> 05 -->
<?php foreach ($galleryGroups as $group): ?>
    <section class="rv-gallery-group <?= $group['bg'] === 'soft' ? 'rv-band-soft' : 'rv-band-ivory' ?>"
             id="gallery-<?= e($group['id']) ?>"
             data-category="<?= e($group['id']) ?>">
        <div class="rv-container">
            <div class="rv-gallery-group-header">
                <span class="rv-gallery-group-num"><?= e($group['num']) ?></span>
                <h2 class="rv-gallery-group-title"><?= e($group['title']) ?></h2>
            </div>

            <div class="rv-gallery-row rv-gallery-row--<?= e($group['id']) ?>">
                <?php foreach ($group['items'] as $item): ?>
                    <figure class="mb-0">
                        <?php if (!empty($item['mobileTitle'])): ?>
                            <figcaption class="rv-eyebrow d-md-none mb-2"><?= e($item['mobileTitle']) ?></figcaption>
                        <?php endif; ?>
                        <div class="rv-photo-frame rv-gallery-card"
                             style="aspect-ratio: <?= e($item['ratio']) ?>;"
                             role="button"
                             tabindex="0"
                             aria-label="Inspect larger photo: <?= e($item['alt']) ?>"
                             data-lightbox-src="<?= e($item['image']) ?>"
                             data-lightbox-alt="<?= e($item['alt']) ?>">
                            <img src="<?= e($item['image']) ?>" alt="<?= e($item['alt']) ?>" loading="lazy">
                        </div>
                    </figure>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endforeach; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
