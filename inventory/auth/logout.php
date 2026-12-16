<?php
// =====================================================
// auth/logout.php — keluar dari aplikasi
// HANYA lewat form POST (tombol 🚪 Keluar di sidebar)
// =====================================================
require __DIR__ . '/../config/app.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/../includes/auth.php';

// 1. Tolak semua request selain POST (misalnya mengetik alamat ini di browser)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('<div style="font-family:sans-serif;max-width:520px;margin:80px auto;padding:24px;'
        . 'border:1px solid #f3c7c0;border-radius:12px;background:#fff5f3;color:#7a2618">'
        . '<h2 style="margin-top:0">Metode tidak diizinkan (405)</h2>'
        . '<p>Logout hanya bisa lewat tombol <b>Keluar</b> di sidebar.</p></div>');
}

// 2. Sesi sudah berakhir (belum login)? Langsung ke halaman login
if (!sudah_login()) {
    redirect('/auth/login.php');
}

// 3. Token CSRF wajib cocok
csrf_verify();

// 4. Hapus data login, beri pesan, lalu kembali ke halaman login
logout_user();
flash('success', 'Kamu sudah logout. Sampai jumpa!');
redirect('/auth/login.php');