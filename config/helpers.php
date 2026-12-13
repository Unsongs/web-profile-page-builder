<?php
// config/helpers.php - Fungsi bersama (dipakai admin dan website publik)

/** Alamat lengkap dari base_url di config. */
function base_url(string $path = ''): string
{
    global $config;
    return rtrim($config['app']['base_url'], '/') . $path;
}

/** Singkatan htmlspecialchars: wajib dipakai setiap menampilkan data. */
function e($teks): string
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

/** Ubah teks jadi slug: huruf kecil, angka, tanda hubung. */
function slugify(string $teks): string
{
    $teks = strtolower(trim($teks));
    $teks = preg_replace('/[^a-z0-9]+/', '-', $teks);
    return trim($teks, '-');
}

/** Redirect lalu hentikan script. */
function redirect_to(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Simpan pesan flash (tampil sekali di halaman berikutnya). */
function set_flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Ambil pesan flash lalu hapus, supaya hanya tampil sekali. */
function get_flash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    if (is_string($f)) {
        return ['type' => 'success', 'message' => $f];
    }
    return is_array($f) ? $f : null;
}