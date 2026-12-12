<?php
function base_url(string $path = ''): string
{
    global $config;
    return rtrim($config['app']['base_url'], '/') . $path;
}

// Singkatan htmlspecialchars, wajib dipakai setiap menampilkan data
function e($teks): string
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}