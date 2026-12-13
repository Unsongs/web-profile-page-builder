<?php
require_once __DIR__ . '/../../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name($config['session']['name'] ?? 'wp_admin_session');
    session_set_cookie_params([
        'lifetime' => $config['session']['lifetime'] ?? 7200,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

// Panggil di baris atas setiap halaman admin yang wajib login
function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: ' . base_url('/admin/login.php'));
        exit;
    }
}