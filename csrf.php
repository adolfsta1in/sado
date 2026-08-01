<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function csrf_is_valid($token) {
    return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function form_rate_limit_allows($key, $seconds = 20) {
    $lastSubmission = isset($_SESSION['form_submissions'][$key]) ? (int)$_SESSION['form_submissions'][$key] : 0;
    return (time() - $lastSubmission) >= $seconds;
}

function form_rate_limit_mark($key) {
    if (!isset($_SESSION['form_submissions'])) {
        $_SESSION['form_submissions'] = [];
    }
    $_SESSION['form_submissions'][$key] = time();
}
?>
