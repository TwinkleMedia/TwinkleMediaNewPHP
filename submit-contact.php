<?php
// Receives the contact form and emails it to the team.
header('Content-Type: application/json; charset=utf-8');

const MAIL_TO = 'info@twinklemediahub.com';
const MAIL_FROM = 'info@twinklemediahub.com'; // must be a mailbox on this domain

function reply(bool $ok, string $message = '', int $code = 200): void {
    http_response_code($code);
    echo json_encode(['ok' => $ok, 'message' => $message]);
    exit;
}

function field(string $name, int $max = 200): string {
    $value = $_POST[$name] ?? '';
    return is_string($value) ? mb_substr(trim($value), 0, $max) : '';
}

// A header value must stay on one line
function oneLine(string $value): string {
    return trim(preg_replace('/[\r\n\t]+/', ' ', $value));
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') reply(false, 'Please use the form.', 405);
if (field('website') !== '') reply(true); // spam bot filled the hidden field

$name = oneLine(field('contactName'));
$phone = oneLine(field('contactPhone', 30));
$email = oneLine(field('contactEmail'));
$service = oneLine(field('serviceInterest'));
$message = field('contactMessage', 5000);

if ($name === '' || $message === '') reply(false, 'Please fill in all required fields.', 422);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) reply(false, 'Please check your email address.', 422);
if (!preg_match('/^[0-9+()\-\s]{7,20}$/', $phone)) reply(false, 'Please check your phone number.', 422);

$body = "New enquiry from the website\n\nName: $name\nPhone: $phone\nEmail: $email\nService: " . ($service ?: '-') . "\n\nMessage:\n$message\n";
$headers = [
    'From' => 'Twinkle Media Hub Website <' . MAIL_FROM . '>',
    'Reply-To' => $email,
    'MIME-Version' => '1.0',
    'Content-Type' => 'text/plain; charset=UTF-8',
];
$subject = mb_encode_mimeheader("Website enquiry: $name", 'UTF-8');

if (!mail(MAIL_TO, $subject, $body, $headers, '-f' . MAIL_FROM)) {
    error_log('Contact form: mail() failed');
    reply(false, 'We could not send your message. Please call us on +91 89761 71333.', 500);
}
reply(true);
