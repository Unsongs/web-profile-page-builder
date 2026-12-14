<?php
// admin/includes/section_types.php - Daftar tipe section + fungsi bantu form (Orang 3)
//
// Menambah tipe baru = tambah satu blok di section_types(), lalu buat
// public/sections/<tipe>.php untuk tampilannya di website.
//
//  'content' = field yang disimpan di kolom content (JSON)
//  'layout'  = field yang disimpan di kolom layout_config (JSON)
//  Tipe field: text, textarea, number, select (butuh 'options'), checkbox

function section_types(): array
{
    // Potongan field yang dipakai berulang
    $judul   = ['label' => 'Judul', 'type' => 'text'];
    $desk    = ['label' => 'Deskripsi', 'type' => 'textarea'];
    $gambar  = ['label' => 'Gambar', 'type' => 'text',
                'hint' => 'Nama file di folder uploads (pemilih media menyusul).'];
    $btnText = ['label' => 'Teks tombol', 'type' => 'text'];
    $btnUrl  = ['label' => 'Link tombol', 'type' => 'text',
                'hint' => 'Contoh: /tentang-kami atau https://...'];
    $limit   = ['label' => 'Jumlah item', 'type' => 'number'];
    $rata    = ['left' => 'Kiri', 'center' => 'Tengah', 'right' => 'Kanan'];

    return [
        'hero' => [
            'label'   => 'Hero Banner',
            'content' => [
                'title'          => ['label' => 'Judul', 'type' => 'text', 'default' => 'Judul Hero'],
                'subtitle'       => ['label' => 'Subjudul', 'type' => 'text'],
                'description'    => $desk,
                'image'          => $gambar,
                'button_text'    => $btnText,
                'button_url'     => $btnUrl,
                'text_alignment' => ['label' => 'Rata teks', 'type' => 'select',
                                     'options' => $rata, 'default' => 'left'],
        'added_by'       => ['label' => 'Ditambah oleh', 'type' => 'text',
                     'hint' => 'Nama orang yang menambahkan section ini.'],
            ],
            'layout'  => [
                'height'        => ['label' => 'Tinggi', 'type' => 'text', 'default' => '600px',
                                    'hint' => 'Contoh: 600px'],
                'content_width' => ['label' => 'Lebar konten', 'type' => 'text', 'default' => '60%',
                                    'hint' => 'Contoh: 60%'],
                'overlay'       => ['label' => 'Lapisan gelap di atas gambar', 'type' => 'checkbox',
                                    'default' => true],
            ],
        ],

        'about' => [
            'label'   => 'Tentang Kami',
            'content' => [
                'title'       => $judul,
                'description' => $desk,
                'image'       => $gambar,
                'button_text' => $btnText,
                'button_url'  => $btnUrl,
            ],
            'layout'  => [
                'columns'        => ['label' => 'Jumlah kolom', 'type' => 'number', 'default' => 2],
                'image_position' => ['label' => 'Posisi gambar', 'type' => 'select',
                                     'options' => ['left' => 'Kiri', 'right' => 'Kanan'], 'default' => 'right'],
            ],
        ],

        'services' => [
            'label'   => 'Layanan',
            'content' => [
                'title'        => $judul,
                'description'  => $desk,
                'display_mode' => ['label' => 'Tampilan', 'type' => 'select',
                                   'options' => ['grid' => 'Grid', 'list' => 'Daftar'], 'default' => 'grid'],
                'columns'      => ['label' => 'Jumlah kolom', 'type' => 'number', 'default' => 3],
            ],
            'layout'  => [
                'columns_desktop' => ['label' => 'Kolom desktop', 'type' => 'number', 'default' => 3],
                'columns_tablet'  => ['label' => 'Kolom tablet', 'type' => 'number', 'default' => 2],
                'columns_mobile'  => ['label' => 'Kolom HP', 'type' => 'number', 'default' => 1],
            ],
        ],

        'statistics' => [
            'label'   => 'Statistik',
            'content' => [
                'title'        => $judul,
                'display_mode' => ['label' => 'Tampilan', 'type' => 'select',
                                   'options' => ['counter' => 'Counter', 'static' => 'Statis'],
                                   'default' => 'counter'],
            ],
            'layout'  => [
                'columns' => ['label' => 'Jumlah kolom', 'type' => 'number', 'default' => 4],
            ],
        ],

        'articles' => [
            'label'   => 'Berita / Artikel',
            'content' => [
                'title'     => $judul,
                'limit'     => $limit + ['default' => 3],
                'show_date' => ['label' => 'Tampilkan tanggal', 'type' => 'checkbox', 'default' => true],
            ],
            'layout'  => [
                'columns' => ['label' => 'Jumlah kolom', 'type' => 'number', 'default' => 3],
            ],
        ],

        'gallery' => [
            'label'   => 'Galeri',
            'content' => [
                'title'        => $judul,
                'limit'        => $limit + ['default' => 6],
                'display_mode' => ['label' => 'Tampilan', 'type' => 'select',
                                   'options' => ['grid' => 'Grid', 'carousel' => 'Carousel'],
                                   'default' => 'grid'],
            ],
            'layout'  => [
                'columns' => ['label' => 'Jumlah kolom', 'type' => 'number', 'default' => 3],
            ],
        ],

        'testimonials' => [
            'label'   => 'Testimoni',
            'content' => [
                'title' => $judul,
                'limit' => $limit + ['default' => 3],
            ],
            'layout'  => [
                'display_mode' => ['label' => 'Tampilan', 'type' => 'select',
                                   'options' => ['carousel' => 'Carousel', 'grid' => 'Grid'],
                                   'default' => 'carousel'],
            ],
        ],

        'team' => [
            'label'   => 'Tim',
            'content' => [
                'title'       => $judul,
                'description' => $desk,
                'limit'       => $limit + ['default' => 4],
            ],
            'layout'  => [
                'columns' => ['label' => 'Jumlah kolom', 'type' => 'number', 'default' => 4],
            ],
        ],

        'contact' => [
            'label'   => 'Kontak',
            'content' => [
                'title'       => $judul,
                'description' => $desk,
            ],
            'layout'  => [],
        ],

        'call_to_action' => [
            'label'   => 'Call to Action',
            'content' => [
                'title'       => $judul,
                'description' => $desk,
                'button_text' => $btnText,
                'button_url'  => $btnUrl,
            ],
            'layout'  => [
                'alignment' => ['label' => 'Rata', 'type' => 'select', 'options' => $rata,
                                'default' => 'center'],
            ],
        ],
    ];
}

/** Nilai bawaan semua field dalam satu grup (content atau layout). */
function section_field_defaults(array $fields): array
{
    $out = [];
    foreach ($fields as $key => $f) {
        if (array_key_exists('default', $f)) {
            $out[$key] = $f['default'];
        } elseif ($f['type'] === 'checkbox') {
            $out[$key] = false;
        } elseif ($f['type'] === 'number') {
            $out[$key] = 0;
        } elseif ($f['type'] === 'select') {
            $keys = array_keys($f['options']);
            $out[$key] = (string)$keys[0];
        } else {
            $out[$key] = '';
        }
    }
    return $out;
}

/**
 * Ambil nilai dari $_POST sesuai daftar field, lalu gabungkan ke data lama.
 * Key lama yang tidak terdaftar dibiarkan utuh (tidak ikut terhapus).
 */
function section_collect(array $fields, array $post, array $existing = []): array
{
    $out      = $existing;
    $defaults = section_field_defaults($fields);

    foreach ($fields as $key => $f) {
        $raw = $post[$key] ?? null;
        $str = is_string($raw) ? trim($raw) : '';

        if ($f['type'] === 'checkbox') {
            $out[$key] = ($raw !== null);
        } elseif ($f['type'] === 'number') {
            $out[$key] = preg_match('/^\d{1,6}$/', $str) ? (int)$str : $defaults[$key];
        } elseif ($f['type'] === 'select') {
            $out[$key] = ($str !== '' && isset($f['options'][$str])) ? $str : $defaults[$key];
        } elseif ($f['type'] === 'textarea') {
            $out[$key] = mb_substr($str, 0, 2000);
        } else {
            $out[$key] = mb_substr($str, 0, 255);
        }
    }
    return $out;
}

/** Array -> teks JSON. Array kosong menjadi {} (bukan []). */
function section_json(array $data): string
{
    return json_encode($data ?: new stdClass(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

/** Teks JSON dari database -> array (aman kalau kosong atau rusak). */
function section_decode($json): array
{
    $a = json_decode((string)$json, true);
    return is_array($a) ? $a : [];
}

/** Cetak satu field form. $group = 'c' (content) atau 'l' (layout). */
function render_field(string $group, string $key, array $f, $value): void
{
    $id   = $group . '_' . $key;
    $name = $group . '[' . $key . ']';
    $hint = !empty($f['hint']) ? '<div class="form-hint">' . e($f['hint']) . '</div>' : '';

    echo '<div class="form-group">';

    if ($f['type'] === 'checkbox') {
        echo '<label style="font-weight:normal;">'
           . '<input type="checkbox" name="' . e($name) . '" value="1"' . ($value ? ' checked' : '') . '> '
           . e($f['label']) . '</label>' . $hint;
    } else {
        echo '<label for="' . e($id) . '">' . e($f['label']) . '</label>';

        if ($f['type'] === 'textarea') {
            echo '<textarea id="' . e($id) . '" name="' . e($name) . '" class="form-control" rows="4" '
               . 'maxlength="2000">' . e($value) . '</textarea>';
        } elseif ($f['type'] === 'select') {
            echo '<select id="' . e($id) . '" name="' . e($name) . '" class="form-control">';
            foreach ($f['options'] as $val => $label) {
                echo '<option value="' . e($val) . '"' . ((string)$value === (string)$val ? ' selected' : '') . '>'
                   . e($label) . '</option>';
            }
            echo '</select>';
        } elseif ($f['type'] === 'number') {
            echo '<input type="number" min="0" id="' . e($id) . '" name="' . e($name) . '" '
               . 'class="form-control" value="' . e($value) . '">';
        } else {
            echo '<input type="text" id="' . e($id) . '" name="' . e($name) . '" class="form-control" '
               . 'maxlength="255" value="' . e($value) . '">';
        }
        echo $hint;
    }

    echo '</div>';
}