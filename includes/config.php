<?php
date_default_timezone_set('Asia/Jakarta');

define('SITE_NAME', 'Akmal Mahesa');
define('SITE_TITLE', 'Akmal Mahesa Herdaka | UI/UX Designer & Front-End Developer');
define('BASE_PATH', dirname(__DIR__));

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function asset(string $path): string {
    return '/assets/' . ltrim($path, '/');
}

function url(string $path = ''): string {
    return '/' . ltrim($path, '/');
}

function is_current_page(string $page): bool {
    $current = basename($_SERVER['SCRIPT_NAME']);
    return $current === $page;
}

function flash_message(): ?array {
    $type = $_GET['status'] ?? null;
    if ($type === 'success') {
        return ['type' => 'success', 'text' => $_GET['msg'] ?? 'Message sent successfully!'];
    }
    if ($type === 'error') {
        return ['type' => 'error', 'text' => $_GET['msg'] ?? 'Something went wrong. Please try again.'];
    }
    return null;
}

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
