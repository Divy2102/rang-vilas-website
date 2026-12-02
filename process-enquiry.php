<?php
/**
 * Rang Vilas — Personal Stay Enquiry Processor (PHP 8+ / XAMPP compatible).
 *
 * Validates, sanitises, logs enquiries locally when writable, and sends email
 * ONLY when MAIL_ENABLED=true and configured via .env. Returns honest JSON for AJAX
 * requests or redirects cleanly with session flash feedback for standard form posts.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php#enquiry-form');
    exit;
}

$isAjax = (
    (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower((string) $_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (!empty($_SERVER['HTTP_ACCEPT']) && strpos((string) $_SERVER['HTTP_ACCEPT'], 'application/json') !== false)
);

/**
 * Send structured JSON response and exit.
 *
 * @param array<string, mixed> $payload
 */
function rv_json_response(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Sanitize free text input safely while preserving normal punctuation.
 */
function rv_clean_text(string $value, int $maxLength = 500): string
{
    $stripped = trim(strip_tags($value));
    return mb_substr($stripped, 0, $maxLength, 'UTF-8');
}

// Verify CSRF token if present in session
$submittedToken = (string) ($_POST['csrf_token'] ?? '');
$sessionToken = (string) ($_SESSION['rv_csrf_token'] ?? '');
if ($sessionToken !== '' && ($submittedToken === '' || !hash_equals($sessionToken, $submittedToken))) {
    $errMsg = 'Security token expired or mismatched. Please refresh the page and submit your enquiry again.';
    if ($isAjax) {
        rv_json_response(403, ['ok' => false, 'status' => 'csrf_error', 'message' => $errMsg]);
    }
    $_SESSION['rv_flash'] = ['ok' => false, 'message' => $errMsg];
    header('Location: contact.php#enquiry-form');
    exit;
}

$fullName = rv_clean_text((string) ($_POST['full_name'] ?? ''), 120);
$mobileNumber = rv_clean_text((string) ($_POST['mobile_number'] ?? ''), 40);
$email = rv_clean_text((string) ($_POST['email'] ?? ''), 160);
$guestsRaw = rv_clean_text((string) ($_POST['guests'] ?? '2'), 10);
$checkIn = rv_clean_text((string) ($_POST['check_in'] ?? ''), 20);
$checkOut = rv_clean_text((string) ($_POST['check_out'] ?? ''), 20);
$roomPref = rv_clean_text((string) ($_POST['room_preference'] ?? 'Not Sure'), 40);
$message = rv_clean_text((string) ($_POST['message'] ?? ''), 1500);
$returnTo = rv_clean_text((string) ($_POST['return_to'] ?? 'contact.php#enquiry-form'), 80);

$allowedRooms = ['Superior', 'Deluxe', 'Suite', 'Not Sure'];
if (!in_array($roomPref, $allowedRooms, true)) {
    $roomPref = 'Not Sure';
}

$errors = [];
if ($fullName === '' || mb_strlen($fullName) < 2) {
    $errors['full_name'] = 'Please enter your full name.';
}
if ($mobileNumber === '' || strlen(preg_replace('/\D+/', '', $mobileNumber)) < 7) {
    $errors['mobile_number'] = 'Please enter a valid mobile or WhatsApp number.';
}
if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors['email'] = 'Please enter a valid email address.';
}

$guests = filter_var($guestsRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]]);
if ($guests === false) {
    $errors['guests'] = 'Please enter between 1 and 20 guests.';
}

$inDate = $checkIn !== '' ? DateTimeImmutable::createFromFormat('Y-m-d', $checkIn) : false;
$outDate = $checkOut !== '' ? DateTimeImmutable::createFromFormat('Y-m-d', $checkOut) : false;
if ($checkIn === '' || $inDate === false) {
    $errors['check_in'] = 'Please select a valid check-in date.';
}
if ($checkOut === '' || $outDate === false) {
    $errors['check_out'] = 'Please select a valid check-out date.';
}
if ($inDate !== false && $outDate !== false && $outDate < $inDate) {
    $errors['check_out'] = 'Check-out date must be on or after check-in date.';
}

if (!empty($errors)) {
    if ($isAjax) {
        rv_json_response(422, [
            'ok' => false,
            'status' => 'validation_error',
            'message' => 'Please review the highlighted fields before sending your enquiry.',
            'errors' => $errors,
        ]);
    }
    $_SESSION['rv_flash'] = ['ok' => false, 'message' => 'Please check the required enquiry fields.', 'errors' => $errors];
    header('Location: ' . ($returnTo !== '' ? $returnTo : 'contact.php#enquiry-form'));
    exit;
}

$record = [
    'timestamp' => gmdate('c'),
    'full_name' => $fullName,
    'mobile_number' => $mobileNumber,
    'email' => $email,
    'guests' => $guests,
    'check_in' => $checkIn,
    'check_out' => $checkOut,
    'room_preference' => $roomPref,
    'message' => $message,
];

// Save an audit copy locally inside storage/ if filesystem permits
$storageDir = __DIR__ . '/storage';
$loggedLocally = false;
if (!is_dir($storageDir)) {
    @mkdir($storageDir, 0750, true);
}
if (is_dir($storageDir) && is_writable($storageDir)) {
    $logLine = json_encode($record, JSON_UNESCAPED_UNICODE) . PHP_EOL;
    $loggedLocally = @file_put_contents($storageDir . '/enquiries.log', $logLine, FILE_APPEND | LOCK_EX) !== false;
}

$waSummary = sprintf(
    "Namaste Rang Vilas team,\nStay Enquiry Details:\nName: %s\nMobile: %s\nEmail: %s\nGuests: %d\nCheck-in: %s\nCheck-out: %s\nRoom Preference: %s\nMessage: %s",
    $fullName,
    $mobileNumber,
    $email,
    $guests,
    $checkIn,
    $checkOut,
    $roomPref,
    $message !== '' ? $message : 'None'
);
$whatsappUrl = rv_whatsapp_url($waSummary);

$mailEnabled = strtolower(rv_env('MAIL_ENABLED', 'false')) === 'true';
$toEmail = rv_env('ENQUIRY_TO_EMAIL', 'reservation@rangvilas.com');
$fromAddress = rv_env('MAIL_FROM_ADDRESS', 'reservation@rangvilas.com');
$fromName = rv_env('MAIL_FROM_NAME', 'Rang Vilas Bundi');

$mailDispatched = false;
if ($mailEnabled && function_exists('mail')) {
    $subject = sprintf('Rang Vilas Stay Enquiry — %s (%s)', $fullName, $roomPref);
    $bodyText = $waSummary . "\n\nSubmitted via Rang Vilas website.";
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . $fromName . ' <' . $fromAddress . '>',
        'Reply-To: ' . $fullName . ' <' . $email . '>',
    ];
    $mailDispatched = @mail($toEmail, $subject, $bodyText, implode("\r\n", $headers));
}

if ($mailDispatched) {
    $status = 'email_sent';
    $userMessage = 'Thank you, ' . $fullName . '. Your stay enquiry has been sent to our reservations team at ' . $toEmail . '. Our team will confirm availability personally by phone or email.';
} elseif ($mailEnabled && !$mailDispatched) {
    $status = 'mail_transport_unavailable';
    $userMessage = 'Your enquiry details were validated' . ($loggedLocally ? ' and recorded locally' : '') . ', but the server could not dispatch outbound mail. Please send via WhatsApp below or call +91 98290 83479 so our team can assist you immediately.';
} else {
    $status = 'local_preview';
    $userMessage = 'Your enquiry details have been validated' . ($loggedLocally ? ' and saved locally' : '') . '. Email relay is disabled in this environment (MAIL_ENABLED=false), so no outbound email was sent. Click WhatsApp below or call +91 98290 83479 to reach our reservations team directly.';
}

if ($isAjax) {
    rv_json_response(200, [
        'ok' => true,
        'status' => $status,
        'mail_dispatched' => $mailDispatched,
        'logged_locally' => $loggedLocally,
        'message' => $userMessage,
        'whatsapp_url' => $whatsappUrl,
    ]);
}

$_SESSION['rv_flash'] = [
    'ok' => true,
    'status' => $status,
    'message' => $userMessage,
    'whatsapp_url' => $whatsappUrl,
];
header('Location: ' . ($returnTo !== '' ? $returnTo : 'contact.php#enquiry-form'));
exit;
