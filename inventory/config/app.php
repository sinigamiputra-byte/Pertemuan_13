<?php
// =====================================================
// config/app.php — pengaturan umum aplikasi
// Pertemuan 13: + cookie session yang lebih aman
//               + batas waktu sesi menganggur
// =====================================================

// Nama aplikasi yang tampil di sidebar dan judul tab browser
define('APP_NAME', 'SI Inventory');

// Alamat folder proyek di htdocs.
// Jika nama folder kamu BUKAN "inventory", ganti nilai di bawah ini.
define('BASE_URL', '/inventory');

// Zona waktu Indonesia bagian barat (agar tanggal & jam sesuai)
date_default_timezone_set('Asia/Jakarta');

// Lama sesi boleh menganggur (tidak membuka halaman apa pun) sebelum
// pengguna otomatis logout, dalam detik. 1800 detik = 30 menit.
define('BATAS_SESI_MENGANGGUR', 1800);

// Session dipakai untuk flash message, token CSRF (pertemuan 11),
// dan data login (pertemuan 13).
// session_start() harus dipanggil SEBELUM ada output HTML apa pun.
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');    // tolak ID session karangan penyerang
    ini_set('session.use_only_cookies', '1');   // ID session hanya lewat cookie, tidak lewat URL
    ini_set('session.gc_maxlifetime', (string) BATAS_SESI_MENGANGGUR); // data session disimpan selama batas ini

    session_set_cookie_params([
        'lifetime' => 0,        // cookie hilang saat browser ditutup
        'path' => '/',
        'httponly' => true,     // cookie tidak bisa dibaca JavaScript (mengurangi dampak XSS)
        'samesite' => 'Lax',    // cookie tidak ikut terkirim pada form POST dari situs lain
    ]);
    session_start();
}