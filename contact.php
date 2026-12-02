<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Contact & Reservations — Rang Vilas, Bundi';
$pageDescription = 'Get in touch with Rang Vilas in Bundi for personal stay enquiries via form, phone, email, or WhatsApp.';
$currentPage = 'contact';

$preselectedRoom = $_GET['room'] ?? 'Suite';
$allowedRooms = ['Superior', 'Deluxe', 'Suite', 'Not Sure'];
$preselectedRoom = in_array($preselectedRoom, $allowedRooms, true) ? $preselectedRoom : 'Suite';

require_once __DIR__ . '/includes/header.php';
?>

<!-- CONTACT / RESERVATIONS & ARRIVAL -->
<section class="rv-reservations-band rv-band-ivory">
    <div class="rv-container">
        <div class="rv-reservations-grid">
            <div class="rv-reservations-left">
                <span class="rv-eyebrow">CONTACT  ·  PERSONAL RESERVATIONS</span>
                <h1 class="rv-page-h1 rv-page-h1-sm">Begin your stay in Bundi.</h1>

                <div class="rv-photo-frame rv-arrival-contact-photo">
                    <img src="assets/images/hero/slide-07-gypsy-arrival.jpg" alt="Arrival gateway at Rang Vilas with classic safari jeep in Bundi">
                </div>

                <div class="rv-body-copy">
                    <p class="mb-1">Rang Vilas · Bundi, Rajasthan</p>
                    <p class="mb-0 rv-contact-phones">
                        <?php foreach ($contacts['phones'] as $idx => $phone): ?>
                            <a href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>"><?= e($phone) ?></a><?= $idx < count($contacts['phones']) - 1 ? '  ·  ' : '' ?>
                        <?php endforeach; ?>
                    </p>
                </div>

                <p class="rv-contact-emails mb-0">
                    Email: <a href="mailto:<?= e($contacts['email']) ?>"><?= e($contacts['email']) ?></a>
                    <span>  ·  Website: </span>
                    <a href="index.php"><?= e($contacts['websiteLabel']) ?></a>
                </p>

                <div class="rv-contact-actions-row">
                    <a href="<?= e($contacts['mapsUrl']) ?>" target="_blank" rel="noopener noreferrer" class="rv-btn rv-btn-lotus">
                        GET DIRECTIONS
                    </a>
                    <a href="<?= e(rv_whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer" class="rv-btn rv-btn-outline-ruby">
                        ENQUIRE ON WHATSAPP
                    </a>
                </div>

                <p class="rv-caption"><?= e($contacts['shortPolicyNote']) ?></p>
            </div>

            <div>
                <?php
                $formVariant = 'contact';
                $selectedRoom = $preselectedRoom;
                $returnTo = 'contact.php#enquiry-form';
                include __DIR__ . '/includes/enquiry-form.php';
                ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
