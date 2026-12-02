<?php
/**
 * Rang Vilas — Shared Footer matching V2.6 Desktop & Mobile layouts.
 */
?>
    </main>

    <footer class="rv-footer">
        <div class="rv-footer-inner">
            <!-- Desktop & Inner Page Multi-Column Footer -->
            <div class="rv-footer-grid">
                <div class="rv-footer-brand-col">
                    <a href="index.php" aria-label="Rang Vilas Homepage">
                        <img src="<?= e($siteMeta['lotusLogo']) ?>" alt="Rang Vilas Lotus Emblem" class="rv-footer-logo" width="104" height="130">
                    </a>
                    <p class="rv-footer-location">Bundi, Rajasthan</p>
                    <p class="rv-footer-summary"><?= e($siteMeta['summary']) ?></p>
                </div>

                <div class="rv-footer-col">
                    <h2 class="rv-footer-heading">CONTACT</h2>
                    <ul class="rv-footer-list">
                        <?php foreach ($contacts['phones'] as $phone): ?>
                            <li>
                                <a href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>"><?= e($phone) ?></a>
                            </li>
                        <?php endforeach; ?>
                        <li><a href="mailto:<?= e($contacts['email']) ?>"><?= e($contacts['email']) ?></a></li>
                        <li><a href="index.php"><?= e($contacts['websiteLabel']) ?></a></li>
                    </ul>
                </div>

                <div class="rv-footer-col">
                    <h2 class="rv-footer-heading">PAGES</h2>
                    <ul class="rv-footer-list">
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="stay.php">Stay</a></li>
                        <li><a href="gallery.php">Gallery</a></li>
                        <li><a href="discover-bundi.php">Discover Bundi</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>

                <div class="rv-footer-col d-none d-lg-block">
                    <h2 class="rv-footer-heading">ENQUIRIES</h2>
                    <ul class="rv-footer-list">
                        <li><a href="contact.php#enquiry-form">Book Your Stay</a></li>
                        <li><a href="<?= e(rv_whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer">Enquire on WhatsApp</a></li>
                        <li><a href="mailto:<?= e($contacts['email']) ?>">Email Us</a></li>
                        <li><a href="<?= e($contacts['mapsUrl']) ?>" target="_blank" rel="noopener noreferrer">Get Directions</a></li>
                    </ul>
                </div>
            </div>

            <div class="rv-footer-divider"></div>

            <div class="rv-footer-bottom">
                <span class="rv-footer-tag d-none d-md-inline"><?= e($siteMeta['footerLine']) ?></span>
                <span class="rv-footer-copy"><?= e($siteMeta['copyright']) ?></span>
            </div>
        </div>
    </footer>

    <!-- Gallery Lightbox Modal -->
    <div class="modal fade" id="rvLightboxModal" tabindex="-1" aria-hidden="true" aria-labelledby="rvLightboxCaption">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rv-lightbox-content">
                <button type="button" class="btn-close rv-lightbox-close" data-bs-dismiss="modal" aria-label="Close photo preview"></button>
                <div class="modal-body p-0 text-center">
                    <img src="" alt="" id="rvLightboxImage" class="img-fluid rv-lightbox-img">
                    <p id="rvLightboxCaption" class="rv-lightbox-caption mb-0"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Rang Vilas Interactions -->
    <script src="assets/js/main.js"></script>
</body>
</html>
