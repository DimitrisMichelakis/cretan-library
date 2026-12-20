<?php

session_start([
    'use_strict_mode' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
]);

function formValue(string $name): string
{
    return is_string($_POST[$name] ?? null) ? $_POST[$name] : '';
}

function escapeHtml(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function formToken(): string
{
    return $_SESSION['form_token'] ??= bin2hex(random_bytes(32));
}

function validFormToken(): bool
{
    return isset($_SESSION['form_token'])
        && hash_equals($_SESSION['form_token'], formValue('form_token'));
}
