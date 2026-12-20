<?php
require_once __DIR__ . '/includes/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validFormToken()) {
    http_response_code(403);
    exit('Forbidden Action');
}

$_SESSION = [];
// Ορίζουμε λήξη στο παρελθόν για να διαγραφεί αμέσως το cookie.
$cookie = session_get_cookie_params();
setcookie(session_name(), '', time() - 3600, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
session_destroy();

header('Location: index.php', true, 303);
exit;
