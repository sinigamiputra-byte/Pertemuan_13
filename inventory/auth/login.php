<?php
// =====================================================
// auth/login.php — form login + proses login
// Halaman ini TIDAK memakai wajib_login(), karena justru tempat untuk login.
// =====================================================
require __DIR__ . '/../config/app.php';
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/../includes/auth.php';

// Sudah login? Tidak perlu login lagi, langsung ke dashboard
if (sudah_login()) {
    redirect('/index.php');
}

$username = '';
$error    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();                                     // 1. tolak request palsu

    $username = inputTeks('username');                 // 2. ambil input
    $password = $_POST['password'] ?? '';              //    password TIDAK di-trim
    if (!is_string($password)) {
        $password = '';
    }

    if (sisa_waktu_kunci() > 0) {                      // 3. sedang dikunci?
        $error = 'Terlalu banyak percobaan gagal. Coba lagi dalam '
               . sisa_waktu_kunci() . ' detik.';
    } elseif ($username === '' || $password === '') {  // 4. ada isian kosong?
        $error = 'Username dan password wajib diisi.';
    } else {
        // 5. cari pengguna berdasarkan username (prepared statement)
        $stmt = $pdo->prepare('SELECT id, nama, username, password, role
                               FROM users
                               WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();                        // satu baris, atau false

        // 6. cocokkan password yang diketik dengan hash di database
        if ($user && password_verify($password, $user['password'])) {
            login_user($user);                         // 7. catat sebagai sudah login
            flash('success', 'Login berhasil. Selamat bekerja, ' . $user['nama'] . '!');
            redirect(ambil_halaman_tujuan());          // 8. ke halaman tujuan / dashboard
        }

        // 9. gagal: hitung, lalu beri pesan yang SENGAJA dibuat umum
        catat_login_gagal();
        $error = 'Username atau password salah.';
    }
}

// Pesan dari halaman lain, misalnya "Silakan login terlebih dahulu."
$pesanFlash = flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="login-page">

<main class="login-card">
    <div class="login-brand">
        <span class="brand-logo">📦</span>
        <div>
            <div class="login-title"><?= e(APP_NAME) ?></div>
            <div class="form-hint">Silakan masuk untuk melanjutkan</div>
        </div>
    </div>

    <?php if ($pesanFlash): ?>
        <div class="alert alert-<?= e($pesanFlash['jenis']) ?>"><?= e($pesanFlash['pesan']) ?></div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= BASE_URL ?>/auth/login.php">
        <!-- Token CSRF: form login juga wajib dilindungi -->
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="50" required autofocus
                   autocomplete="username" class="form-control" value="<?= e($username) ?>">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required
                   autocomplete="current-password" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary btn-block">🔐 Masuk</button>
    </form>

    <p class="login-footer">Praktek Pemrograman WEB II · Politeknik Bisnis Indonesia</p>
</main>

</body>
</html>