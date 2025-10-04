<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1) Clear all session data
$_SESSION = []; // or session_unset();

// 2) Delete the session cookie (if used)
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// 3) Destroy the session on the server
session_destroy();

// 4) Clear any app-specific auth cookies (if you set them)
setcookie("username", "", time() - 3600, "/");
setcookie("firstname", "", time() - 3600, "/");
setcookie("lastname", "", time() - 3600, "/");
setcookie("korisnikid", "", time() - 3600, "/");
