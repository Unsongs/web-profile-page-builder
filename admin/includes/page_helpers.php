<?php
// admin/includes/page_helpers.php - Fungsi bantu pengelola halaman (Orang 2)

/** Ubah teks jadi slug: huruf kecil, angka, tanda hubung. */
function slugify(string $teks): string
{
    $teks = strtolower(trim($teks));
    $teks = preg_replace('/[^a-z0-9]+/', '-', $teks);
    return trim($teks, '-');
}

/** Simpan pesan flash (ditampilkan sekali di pages.php). */
function set_flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Redirect lalu hentikan script. */
function redirect_to(string $url): void
{
    header('Location: ' . $url);
    exit;
}