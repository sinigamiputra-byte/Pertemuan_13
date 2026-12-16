<?php
// =====================================================
// barang/_fungsi.php — fungsi khusus data barang
// Dipakai oleh tambah.php dan edit.php (file ini tidak dibuka langsung).
// =====================================================

// Mengambil seluruh kategori untuk pilihan dropdown
function daftarKategori(PDO $pdo): array
{
    $sql = 'SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori ASC';
    return $pdo->query($sql)->fetchAll();
}

// Mengambil seluruh isian form barang dari $_POST dan merapikannya
function ambilInputBarang(): array
{
    return [
        'kode_barang'  => strtoupper(inputTeks('kode_barang')), // brg-009 -> BRG-009
        'nama_barang'  => inputTeks('nama_barang'),
        'kategori_id'  => inputTeks('kategori_id'),
        'satuan'       => inputTeks('satuan'),
        'harga'        => inputTeks('harga'),
        'stok'         => inputTeks('stok'),
        'stok_minimum' => inputTeks('stok_minimum'),
    ];
}

// Memeriksa apakah teks berisi bilangan bulat dalam rentang $min–$max.
// Hasil: angka (int) jika valid, atau null jika tidak valid.
function bilanganBulat(string $nilai, int $min, int $max): ?int
{
    $hasil = filter_var($nilai, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => $min, 'max_range' => $max],
    ]);
    return $hasil === false ? null : $hasil;
}

// Memvalidasi data barang.
// $denganStok  : true saat tambah (stok awal diisi), false saat ubah
// $idDiabaikan : id barang yang sedang diubah (0 saat tambah)
// Hasil: array error dengan kunci nama field. Array kosong = semua valid.
function validasiBarang(PDO $pdo, array $data, bool $denganStok, int $idDiabaikan = 0): array
{
    $errors = [];

    // 1. Kode barang: wajib, 3–20 karakter (A–Z, 0–9, -), dan unik
    if ($data['kode_barang'] === '') {
        $errors['kode_barang'] = 'Kode barang wajib diisi.';
    } elseif (!preg_match('/^[A-Z0-9-]{3,20}$/', $data['kode_barang'])) {
        $errors['kode_barang'] = 'Kode 3–20 karakter, hanya huruf, angka, dan tanda minus (-).';
    } else {
        // "id <> ?" = abaikan barang yang sedang diubah. Saat tambah nilainya 0.
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM barang WHERE kode_barang = ? AND id <> ?');
        $stmt->execute([$data['kode_barang'], $idDiabaikan]);
        if ((int) $stmt->fetchColumn() > 0) {
            $errors['kode_barang'] = 'Kode barang sudah dipakai barang lain.';
        }
    }

    // 2. Nama barang: wajib, maksimal 150 karakter
    if ($data['nama_barang'] === '') {
        $errors['nama_barang'] = 'Nama barang wajib diisi.';
    } elseif (mb_strlen($data['nama_barang']) > 150) {
        $errors['nama_barang'] = 'Nama barang maksimal 150 karakter.';
    }

    // 3. Kategori: harus angka DAN benar-benar ada di tabel kategori
    $kategoriId = bilanganBulat($data['kategori_id'], 1, 2147483647);
    if ($kategoriId === null) {
        $errors['kategori_id'] = 'Pilih salah satu kategori.';
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM kategori WHERE id = ?');
        $stmt->execute([$kategoriId]);
        if ((int) $stmt->fetchColumn() === 0) {
            $errors['kategori_id'] = 'Kategori tidak ditemukan.';
        }
    }

    // 4. Satuan: wajib, maksimal 20 karakter
    if ($data['satuan'] === '') {
        $errors['satuan'] = 'Satuan wajib diisi.';
    } elseif (mb_strlen($data['satuan']) > 20) {
        $errors['satuan'] = 'Satuan maksimal 20 karakter.';
    }

    // 5. Harga: bilangan bulat 0 sampai 1 miliar
    if (bilanganBulat($data['harga'], 0, 1000000000) === null) {
        $errors['harga'] = 'Harga harus bilangan bulat 0 – 1.000.000.000 (tanpa titik).';
    }

    // 6. Stok awal: hanya diperiksa saat TAMBAH
    if ($denganStok && bilanganBulat($data['stok'], 0, 1000000) === null) {
        $errors['stok'] = 'Stok awal harus bilangan bulat 0 – 1.000.000.';
    }

    // 7. Stok minimum: bilangan bulat 0 sampai 1 juta
    if (bilanganBulat($data['stok_minimum'], 0, 1000000) === null) {
        $errors['stok_minimum'] = 'Stok minimum harus bilangan bulat 0 – 1.000.000.';
    }

    return $errors;
}