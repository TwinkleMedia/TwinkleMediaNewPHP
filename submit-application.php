<?php
// Receives the career form and emails it to the team.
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

$name = oneLine(field('fullName'));
$email = oneLine(field('email'));
$phone = oneLine(field('phone', 30));
$position = oneLine(field('position'));
$experience = oneLine(field('experience', 40));
$message = field('message', 5000);

if ($name === '' || $position === '') reply(false, 'Please fill in all required fields.', 422);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) reply(false, 'Please check your email address.', 422);
if (!preg_match('/^[0-9+()\-\s]{7,20}$/', $phone)) reply(false, 'Please check your phone number.', 422);

$file = $_FILES['resume'] ?? null;
if (!$file || is_array($file['error']) || $file['error'] !== UPLOAD_ERR_OK) reply(false, 'Please attach your resume (max 5MB).', 422);
if ($file['size'] > 5 * 1024 * 1024) reply(false, 'The resume must be smaller than 5MB.', 422);

$types = [
    'pdf' => 'application/pdf',
    'doc' => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$content = file_get_contents($file['tmp_name']);
$starts = ['pdf' => '%PDF', 'doc' => "\xD0\xCF\x11\xE0", 'docx' => "PK\x03\x04"];
if (!isset($types[$ext]) || strncmp($content, $starts[$ext], strlen($starts[$ext])) !== 0) reply(false, 'Please upload a PDF, DOC or DOCX file.', 422);

$fileName = (preg_replace('/[^A-Za-z0-9]+/', '-', $name) ?: 'resume') . "-resume.$ext";
$body = "New job application from the website\n\nName: $name\nEmail: $email\nPhone: $phone\nPosition: $position\nExperience: " . ($experience ?: '-') . "\n\nMessage:\n" . ($message ?: '-') . "\n";
$boundary = 'tmh' . bin2hex(random_bytes(12));
$mime = "--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($body))
    . "--$boundary\r\nContent-Type: {$types[$ext]}; name=\"$fileName\"\r\nContent-Transfer-Encoding: base64\r\nContent-Disposition: attachment; filename=\"$fileName\"\r\n\r\n" . chunk_split(base64_encode($content))
    . "--$boundary--\r\n";
$headers = [
    'From' => 'Twinkle Media Hub Website <' . MAIL_FROM . '>',
    'Reply-To' => $email,
    'MIME-Version' => '1.0',
    'Content-Type' => "multipart/mixed; boundary=\"$boundary\"",
];
$subject = mb_encode_mimeheader("Job application: $position - $name", 'UTF-8');

if (!mail(MAIL_TO, $subject, $mime, $headers, '-f' . MAIL_FROM)) {
    error_log('Career form: mail() failed');
    reply(false, 'We could not send your application. Please email it to info@twinklemediahub.com.', 500);
}
reply(true);
