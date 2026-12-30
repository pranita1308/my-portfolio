<?php

if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS'])
                    && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax'
    ]);

    session_start();
}

define('BASE_URL', '/StartWithHope/My_Work/pranita_portfolio/');

function e($value)
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function url($path = '')
{
    return BASE_URL . ltrim($path, '/');
}

function csrfToken()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function verifyCsrf()
{
    $token = $_POST['csrf'] ?? '';

    if (
        !is_string($token) ||
        empty($_SESSION['csrf']) ||
        !hash_equals($_SESSION['csrf'], $token)
    ) {
        http_response_code(403);
        exit('Invalid request. Refresh the page and try again.');
    }
}

function redirectTo($path)
{
    header('Location: ' . url($path));
    exit;
}

function validLink($link)
{
    return filter_var($link, FILTER_VALIDATE_URL)
        && in_array(
            strtolower(parse_url($link, PHP_URL_SCHEME)),
            ['http', 'https'],
            true
        );
}