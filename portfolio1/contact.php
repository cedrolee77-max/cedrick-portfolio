<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php#contact'); exit; }

function clean(string $value): string { return trim(strip_tags($value)); }
$name = clean($_POST['name'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$subject = clean($_POST['subject'] ?? 'Portfolio enquiry');
$message = clean($_POST['message'] ?? '');

if (!$name || !$email || !$message) { header('Location: index.php?status=invalid#contact'); exit; }

$recipientEmail = 'cedrlee77@gmail.com';
$body = "Name: $name\nEmail: $email\n\n$message";
$sent = @mail($recipientEmail, "Portfolio: $subject", $body, "From: $email\r\nReply-To: $email");

// Keep a local copy in development when email is not configured.
$storage = __DIR__ . '/storage';
if (!is_dir($storage)) { mkdir($storage, 0755, true); }
file_put_contents($storage . '/messages.log', '[' . date('c') . "] $body\n---\n", FILE_APPEND | LOCK_EX);
header('Location: index.php?status=' . ($sent ? 'sent' : 'saved') . '#contact');
exit;
