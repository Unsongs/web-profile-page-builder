# Web Profile Page Builder

Dashboard page builder untuk membangun halaman profil website. Admin menyusun halaman dari section (hero, layanan, statistik, dst.), lalu hasilnya tampil di website publik.

Dibuat dengan PHP native (tanpa framework) dan MySQL.

## Cara memasang di laptop

1. Pasang Laragon (atau XAMPP) dan Git.
2. Clone repo ke folder web server (`C:\laragon\www\`):
   ```bash
   git clone https://github.com/Unsongs/web-profile-page-builder.git
   cd web-profile-page-builder
   git checkout develop
   ```
3. Salin `config/config.example.php` menjadi `config/config.php`, lalu sesuaikan:
   - `db.name` : nama database (disarankan `db_webprofile`)
   - `db.user` dan `db.pass` : Laragon/XAMPP biasanya `root` dan kosong
   - `app.base_url` : alamat proyek, contoh `http://localhost/web-profile-page-builder`
4. Buat database `db_webprofile` (charset `utf8mb4`), lalu impor `database/database_webprofile.sql`. (Kalau sudah punya database sql langsung saja impor ke direktori database/)
5. Buka `base_url` + `/admin/login.php`, login dengan:
   - Username: `admin`
   - Password: `ChangeMe123!`

`config/config.php` tidak ikut Git (berisi pengaturan lokal masing-masing). Jangan di-commit.

## Struktur folder

| Folder            | Isi                                                     |
| ----------------- | ------------------------------------------------------- |
| `admin/`          | Halaman dashboard (butuh login)                         |
| `admin/includes/` | `auth.php`, `header.php`, `sidebar.php`, `footer.php`   |
| `public/`         | Website yang dilihat pengunjung                         |
| `config/`         | Konfigurasi dan koneksi database (`db.php`)             |
| `assets/`         | CSS, JS, gambar                                         |
| `uploads/`        | File yang diunggah lewat media library (tidak ikut Git) |
| `database/`       | File SQL dan perubahan struktur database                |

## Membuat halaman admin baru

Semua halaman admin memakai kerangka ini:

```php
<?php
require __DIR__ . '/includes/auth.php';
require_login();

$pageTitle  = 'Judul Halaman';
$activeMenu = 'pages';        // samakan dengan 'key' di sidebar.php

// ... logika dan query di sini ...

require __DIR__ . '/includes/header.php';
?>

<!-- isi halaman di sini -->

<?php require __DIR__ . '/includes/footer.php'; ?>
```

Setelah halaman jadi, aktifkan menunya: buka `admin/includes/sidebar.php`, ganti `'url' => null` pada **baris menumu sendiri** menjadi alamat file, misalnya `'/admin/pages.php'`.

## Fungsi dan variabel yang tersedia

| Nama                                             | Fungsi                                                                |
| ------------------------------------------------ | --------------------------------------------------------------------- |
| `$pdo`                                           | Koneksi database (PDO)                                                |
| `$config`                                        | Isi `config/config.php`                                               |
| `require_login()`                                | Mengalihkan ke login jika belum masuk                                 |
| `base_url('/admin/x.php')`                       | Membuat alamat lengkap                                                |
| `e($teks)`                                       | Mengamankan teks sebelum ditampilkan (wajib untuk data dari database) |
| `$_SESSION['user_id']`, `$_SESSION['user_name']` | Pengguna yang sedang login                                            |

Komponen CSS yang sudah ada: `.cards`, `.card-stat`, `.box`, `.box-title`, `.box-body`, `table.table`, `.btn`, `.btn-danger`, `.btn-success`, `.btn-default` (lihat `assets/css/admin.css`).

## Aturan kerja tim

1. Jangan push langsung ke `main`. Buat branch dari `develop`, contoh `fitur/halaman`:
   ```bash
   git checkout develop
   git pull origin develop
   git checkout -b fitur/halaman
   ```
2. Commit kecil dan sering, pesan commit jelas. Sebelum mulai kerja, `git pull origin develop`.
3. Hanya ubah file milikmu. Di `sidebar.php`, ubah hanya barismu.
4. Query selalu memakai prepared statement (`$pdo->prepare(...)`), tampilkan data dengan `e()`.
5. Jika mengubah struktur database, buat file baru di `database/` bernama `perubahan_TANGGAL_deskripsi.sql`, lalu kabari grup.
6. Jangan commit file sementara (`tes_*.php`, `buat_admin.php`) atau `config/config.php`.
