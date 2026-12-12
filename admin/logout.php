<?php
require __DIR__ . '/includes/auth.php';

$_SESSION = [];
session_destroy();

header('Location: ' . base_url('/admin/login.php'));
exit;