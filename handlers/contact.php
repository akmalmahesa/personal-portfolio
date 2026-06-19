<?php
require_once __DIR__ . '/../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /?status=error&msg=' . urlencode('Invalid request.'));
    exit;
}

$honeypot = trim($_POST['website'] ?? '');
if ($honeypot !== '') {
    header('Location: /#contact');
    exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    header('Location: /?status=error&msg=' . urlencode('All fields are required.') . '#contact');
    exit;
}

if (mb_strlen($name) > 100 || mb_strlen($email) > 200 || mb_strlen($message) > 2000) {
    header('Location: /?status=error&msg=' . urlencode('Input too long.') . '#contact');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: /?status=error&msg=' . urlencode('Please enter a valid email address.') . '#contact');
    exit;
}

$timestamp = date('Y-m-d H:i:s');
$line = sprintf(
    "[%s] Name: %s | Email: %s | Message: %s\n",
    $timestamp,
    $name,
    $email,
    str_replace(["\r\n", "\n", "\r"], ' ', $message)
);

$file = __DIR__ . '/../data/messages.txt';
$fp = fopen($file, 'a');
if ($fp && flock($fp, LOCK_EX)) {
    fwrite($fp, $line);
    flock($fp, LOCK_UN);
    fclose($fp);
    header('Location: /?status=success&msg=' . urlencode('Thanks for reaching out! I\'ll get back to you soon.') . '#contact');
} else {
    header('Location: /?status=error&msg=' . urlencode('Could not save your message. Please try again.') . '#contact');
}
exit;
