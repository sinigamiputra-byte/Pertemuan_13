<?php
// =====================================================
// includes/csrf.php — perlindungan CSRF (Cross-Site Request Forgery)
// =====================================================

// Membuat token acak (sekali per session) lalu mengembalikannya.
// Dipanggil di dalam setiap form method="post".
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        // random_bytes(32) = 32 byte acak yang aman, bin2hex = jadi 64 karakter
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Memeriksa token yang dikirim form. Jika tidak cocok, request dihentikan.
// Dipanggil PALING AWAL saat memproses POST.
function csrf_verify(): void
{
    $tokenForm    = $_POST['csrf_token'] ?? '';
    $tokenSession = $_SESSION['csrf_token'] ?? '';

    if ($tokenSession === ''
        || !is_string($tokenForm)
        || !hash_equals($tokenSession, $tokenForm)) {
        http_response_code(403);
        exit('<div style="font-family:sans-serif;max-width:520px;margin:80px auto;padding:24px;'
            . 'border:1px solid #f3c7c0;border-radius:12px;background:#fff5f3;color:#7a2618">'
            . '<h2 style="margin-top:0">Permintaan ditolak (403)</h2>'
            . '<p>Token keamanan tidak valid atau sudah kedaluwarsa. '
            . 'Kembali ke halaman sebelumnya, muat ulang (F5), lalu kirim form lagi.</p></div>');
    }
}