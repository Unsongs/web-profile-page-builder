<?php
require __DIR__ . '/config/db.php';

$username = 'admin';
$email    = 'admin@example.com';
$name     = 'Administrator';
$password = 'Kyuunza123!';

$hash = password_hash($password, PASSWORD_DEFAULT);

$cek = $pdo->prepare('SELECT id FROM wp_users WHERE username = ?');
$cek->execute([$username]);
$id = $cek->fetchColumn();

if ($id) {
    $pdo->prepare('UPDATE wp_users SET password = ?, status = 1 WHERE id = ?')
        ->execute([$hash, $id]);
    echo "Password user '$username' diperbarui.";
} else {
    $pdo->prepare('INSERT INTO wp_users (name, username, email, password, status, created_at)
                   VALUES (?, ?, ?, ?, 1, NOW())')
        ->execute([$name, $username, $email, $hash]);
    echo "User '$username' dibuat.";
}