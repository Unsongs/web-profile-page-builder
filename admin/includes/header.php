<?php
// Variabel yang diisi halaman pemanggil: $pageTitle dan $activeMenu
$pageTitle  = $pageTitle  ?? 'Dashboard';
$activeMenu = $activeMenu ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= e($config['app']['name'] ?? 'Admin') ?></title>
    <link rel="stylesheet" href="<?= base_url('/assets/css/admin.css') ?>">
</head>
<body>
<div class="wrapper">
    <?php require __DIR__ . '/sidebar.php'; ?>

    <div class="main">
        <header class="topbar">
            <div class="topbar-title"><?= e($pageTitle) ?></div>
            <div class="topbar-user">
                <span><?= e($_SESSION['user_name'] ?? '') ?></span>
                <a class="btn-logout" href="<?= base_url('/admin/logout.php') ?>">Keluar</a>
            </div>
        </header>

        <main class="content">
            <?php if ($flash = get_flash()): ?>
                <div class="alert alert-<?= ($flash['type'] ?? '') === 'error' ? 'error' : 'success' ?>">
                    <?= e($flash['message'] ?? '') ?>
                </div>
            <?php endif; ?>