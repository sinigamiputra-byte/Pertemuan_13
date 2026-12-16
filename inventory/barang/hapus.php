<?php
// =====================================================
// barang/hapus.php — menghapus satu barang
// HANYA bisa dipanggil lewat form POST (tombol 🗑️ Hapus di barang/index.php)
// =====================================================
require __DIR__ . '/../config/app.php';
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/csrf.php';

// 1. Tolak semua request selain POST.
//    Contoh: mengetik hapus.php?id=3 di alamat browser -> ditolak.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);          // 405 = Method Not Allowed
    header('Allow: POST');
    exit('<div style="font-family:sans-serif;max-width:520px;margin:80px auto;padding:24px;'
        . 'border:1px solid #f3c7c0;border-radius:12px;background:#fff5f3;color:#7a2618">'
        . '<h2 style="margin-top:0">Metode tidak diizinkan (405)</h2>'
        . '<p>Data hanya bisa dihapus lewat tombol <b>Hapus</b> di halaman Data Barang.</p></div>');
}

// 2. Tolak request palsu: token CSRF wajib cocok (jika tidak -> 403)
csrf_verify();

// 3. Ambil id dari form, pastikan berupa bilangan bulat mulai dari 1
$id = filter_var(inputTeks('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false) {
    flash('danger', 'ID barang tidak valid.');
    redirect('/barang/index.php');
}

// 4. Pastikan barangnya ada, sekaligus ambil kode & nama untuk isi pesan
$stmt = $pdo->prepare('SELECT kode_barang, nama_barang FROM barang WHERE id = ?');
$stmt->execute([$id]);
$barang = $stmt->fetch();

if (!$barang) {
    flash('danger', 'Barang tidak ditemukan. Mungkin sudah dihapus sebelumnya.');
    redirect('/barang/index.php');
}

$label = $barang['kode_barang'] . ' (' . $barang['nama_barang'] . ')';

// 5. Hapus dengan prepared statement
try {
    $stmt = $pdo->prepare('DELETE FROM barang WHERE id = ?');
    $stmt->execute([$id]);

    flash('success', 'Barang ' . $label . ' berhasil dihapus.');
} catch (PDOException $e) {
    // errorInfo[1] = kode error asli MySQL/MariaDB.
    // 1451 = baris ini masih dipakai tabel lain (FOREIGN KEY ... ON DELETE RESTRICT)
    if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
        flash('danger', 'Barang ' . $label . ' tidak bisa dihapus karena sudah memiliki riwayat transaksi.');
    } else {
        error_log('Gagal menghapus barang: ' . $e->getMessage());   // detail hanya ke log
        flash('danger', 'Terjadi kesalahan pada server. Barang belum terhapus.');
    }
}

// 6. Kembali ke Data Barang (pola Post/Redirect/Get)
redirect('/barang/index.php');