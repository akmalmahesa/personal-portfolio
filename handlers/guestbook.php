<?php
require_once __DIR__ . '/../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /#guestbook');
    exit;
}

$honeypot = trim($_POST['favorite_color'] ?? '');
if ($honeypot !== '') {
    header('Location: /#guestbook');
    exit;
}

session_start();
$now = time();
$last_submit = $_SESSION['guestbook_last'] ?? 0;
if ($now - $last_submit < 10) {
    header('Location: /?status=error&msg=' . urlencode('Please wait a moment before posting again.') . '#guestbook');
    exit;
}

$name    = trim($_POST['guest_name'] ?? '');
$message = trim($_POST['guest_message'] ?? '');

if ($name === '' || $message === '') {
    header('Location: /?status=error&msg=' . urlencode('Name and message are required.') . '#guestbook');
    exit;
}

if (mb_strlen($name) > 80 || mb_strlen($message) > 500) {
    header('Location: /?status=error&msg=' . urlencode('Input too long.') . '#guestbook');
    exit;
}

$file = __DIR__ . '/../data/guestbook.json';
$entries = [];
if (is_file($file)) {
    $raw = file_get_contents($file);
    if ($raw !== false) {
        $entries = json_decode($raw, true) ?: [];
    }
}

$entry = [
    'name'    => $name,
    'message' => $message,
    'date'    => date('Y-m-d H:i:s'),
];

array_unshift($entries, $entry);

$entries = array_slice($entries, 0, 100);

$fp = fopen($file, 'w');
if ($fp && flock($fp, LOCK_EX)) {
    fwrite($fp, json_encode($entries, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    flock($fp, LOCK_UN);
    fclose($fp);
    $_SESSION['guestbook_last'] = $now;
    header('Location: /?status=success&msg=' . urlencode('Thanks for signing the guestbook!') . '#guestbook');
} else {
    header('Location: /?status=error&msg=' . urlencode('Could not save your entry.') . '#guestbook');
}
exit;
