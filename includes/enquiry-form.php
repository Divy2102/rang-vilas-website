<?php
/**
 * Rang Vilas — Shared Stay Enquiry Panel (`V2.6 / Reservation / Form Panel`).
 *
 * Optional variables before include:
 * - $selectedRoom (string: 'Superior' | 'Deluxe' | 'Suite' | 'Not Sure')
 * - $formVariant (string: 'home' | 'contact')
 * - $returnTo (string: redirect target for non-JS POST)
 */

$selectedRoom = $selectedRoom ?? 'Not Sure';
$allowedRooms = ['Superior', 'Deluxe', 'Suite', 'Not Sure'];
if (!in_array($selectedRoom, $allowedRooms, true)) {
    $selectedRoom = 'Not Sure';
}
$formVariant = $formVariant ?? 'home';
$returnTo = $returnTo ?? ($formVariant === 'contact' ? 'contact.php#enquiry-form' : 'index.php#enquiry-form');
$flash = $_SESSION['rv_flash'] ?? null;
if (isset($_SESSION['rv_flash'])) {
    unset($_SESSION['rv_flash']);
}
?>
<div class="rv-form-panel" id="enquiry-form">
    <span class="rv-eyebrow">RESERVATIONS</span>
    <h3 class="rv-form-title">Enquire about your stay</h3>

    <?php if (is_array($flash) && !empty($flash['message'])): ?>
        <div class="rv-form-alert <?= !empty($flash['ok']) ? 'is-success' : 'is-error' ?>" role="status" aria-live="polite">
            <p class="mb-0"><?= e((string) $flash['message']) ?></p>
        </div>
    <?php endif; ?>

    <form action="process-enquiry.php" method="post" class="rv-enquiry-form" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(rv_csrf_token()) ?>">
        <input type="hidden" name="return_to" value="<?= e($returnTo) ?>">
        <input type="hidden" name="room_preference" value="<?= e($selectedRoom) ?>" class="rv-room-pref-input">

        <div class="rv-form-grid">
            <div class="rv-field">
                <label class="rv-field-label" for="rvFullName">FULL NAME</label>
                <input type="text"
                       id="rvFullName"
                       name="full_name"
                       class="rv-field-control"
                       placeholder="Your name"
                       required
                       autocomplete="name">
                <span class="rv-field-error" data-error-for="full_name"></span>
            </div>

            <div class="rv-field">
                <label class="rv-field-label" for="rvMobile">MOBILE NUMBER</label>
                <input type="tel"
                       id="rvMobile"
                       name="mobile_number"
                       class="rv-field-control"
                       placeholder="+91"
                       required
                       autocomplete="tel">
                <span class="rv-field-error" data-error-for="mobile_number"></span>
            </div>

            <div class="rv-field">
                <label class="rv-field-label" for="rvEmail">EMAIL</label>
                <input type="email"
                       id="rvEmail"
                       name="email"
                       class="rv-field-control"
                       placeholder="you@email.com"
                       required
                       autocomplete="email">
                <span class="rv-field-error" data-error-for="email"></span>
            </div>

            <div class="rv-field">
                <label class="rv-field-label" for="rvGuests">NUMBER OF GUESTS</label>
                <input type="number"
                       id="rvGuests"
                       name="guests"
                       class="rv-field-control"
                       min="1"
                       max="20"
                       value="2"
                       required>
                <span class="rv-field-error" data-error-for="guests"></span>
            </div>

            <div class="rv-field">
                <label class="rv-field-label" for="rvCheckIn">CHECK-IN DATE</label>
                <input type="date"
                       id="rvCheckIn"
                       name="check_in"
                       class="rv-field-control rv-date-control"
                       required>
                <span class="rv-field-error" data-error-for="check_in"></span>
            </div>

            <div class="rv-field">
                <label class="rv-field-label" for="rvCheckOut">CHECK-OUT DATE</label>
                <input type="date"
                       id="rvCheckOut"
                       name="check_out"
                       class="rv-field-control rv-date-control"
                       required>
                <span class="rv-field-error" data-error-for="check_out"></span>
            </div>
        </div>

        <div class="rv-room-pref-group">
            <span class="rv-field-label d-block">ROOM PREFERENCE</span>
            <div class="rv-chip-row" role="radiogroup" aria-label="Room Preference">
                <?php foreach ($allowedRooms as $roomOption): ?>
                    <?php $isActive = ($selectedRoom === $roomOption); ?>
                    <button type="button"
                            class="rv-chip<?= $isActive ? ' is-active' : '' ?>"
                            data-room-option="<?= e($roomOption) ?>"
                            aria-pressed="<?= $isActive ? 'true' : 'false' ?>">
                        <?= e($roomOption) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="rv-field rv-field-full">
            <label class="rv-field-label" for="rvMessage">MESSAGE</label>
            <textarea id="rvMessage"
                      name="message"
                      rows="2"
                      class="rv-field-control rv-textarea-control"
                      placeholder="Anything we should know before you arrive?"></textarea>
            <span class="rv-field-error" data-error-for="message"></span>
        </div>

        <div class="rv-form-feedback" aria-live="polite" hidden></div>

        <div class="rv-form-actions">
            <button type="submit" class="rv-btn rv-btn-primary rv-submit-btn">SEND STAY ENQUIRY</button>
            <a href="<?= e(rv_whatsapp_url()) ?>"
               target="_blank"
               rel="noopener noreferrer"
               class="rv-btn <?= $formVariant === 'contact' ? 'rv-btn-outline-ruby' : 'rv-btn-whatsapp' ?> rv-whatsapp-submit">
                ENQUIRE ON WHATSAPP
            </a>
        </div>

        <p class="rv-form-policy"><?= e($contacts['policyNote']) ?></p>
    </form>
</div>
