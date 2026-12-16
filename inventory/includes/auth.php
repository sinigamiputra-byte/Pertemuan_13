<?php
// =====================================================
// includes/auth.php — login, logout, dan hak akses (Pertemuan 13)
// Dipanggil SETELAH config/app.php dan includes/functions.php,
// karena memakai session, BASE_URL, flash(), dan redirect().
// =====================================================

// Aturan kunci sementara saat password salah berulang kali
const MAKS_GAGAL_LOGIN = 5;    // jumlah percobaan salah sebelum dikunci
const LAMA_KUNCI_LOGIN = 60;   // lama kunci, dalam detik

// -----------------------------------------------------
// 1. Membaca status login
// -----------------------------------------------------

// Data pengguna yang sedang login (id, nama, username, role), atau null
function user_login(): ?array
{
    return $_SESSION['user'] ?? null;
}

// true jika ada pengguna yang sedang login
function sudah_login(): bool
{
    return user_login() !== null;
}

// true jika pengguna yang sedang login ber-role admin
function is_admin(): bool
{
    return (user_login()['role'] ?? '') === 'admin';
}

// -----------------------------------------------------
// 2. Login dan logout
// -----------------------------------------------------

// Mencatat pengguna sebagai "sudah login".
// Dipanggil HANYA setelah password_verify() berhasil.
function login_user(array $user): void
{
    // Ganti ID session. ID lama (yang mungkin sudah diketahui penyerang)
    // tidak berlaku lagi -> mencegah session fixation.
    session_regenerate_id(true);

    // Simpan data seperlunya. Hash password TIDAK ikut disimpan.
    $_SESSION['user'] = [
        'id'       => (int) $user['id'],
        'nama'     => $user['nama'],
        'username' => $user['username'],
        'role'     => $user['role'],
    ];
    $_SESSION['waktu_login']    = time();
    $_SESSION['terakhir_aktif'] = time();

    // Sesi baru = token CSRF baru. Hitungan gagal login juga direset.
    unset($_SESSION['csrf_token'], $_SESSION['login_gagal'], $_SESSION['login_kunci_sampai']);
}

// Mengeluarkan pengguna: kosongkan session, lalu ganti ID session
function logout_user(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
}

// -----------------------------------------------------
// 3. Penjaga halaman (auth guard)
// -----------------------------------------------------

// Dipanggil di bagian paling atas SETIAP halaman yang butuh login
function wajib_login(): void
{
    $pesan = 'Silakan login terlebih dahulu.';

    // a. Sudah login, tetapi terlalu lama tidak aktif -> logout otomatis
    if (sudah_login() && time() - ($_SESSION['terakhir_aktif'] ?? 0) > BATAS_SESI_MENGANGGUR) {
        logout_user();
        $pesan = 'Sesi berakhir karena terlalu lama tidak aktif. Silakan login lagi.';
    }

    // b. Belum login -> ingat alamat tujuan, lalu ke halaman login
    if (!sudah_login()) {
        ingat_halaman_tujuan();
        flash('info', $pesan);
        redirect('/auth/login.php');
    }

    // c. Sudah login -> catat waktu aktif terakhir
    $_SESSION['terakhir_aktif'] = time();

    // d. Halaman berisi data pribadi tidak boleh disimpan di cache browser,
    //    agar tombol Back setelah logout tidak menampilkan data lama
    header('Cache-Control: no-store, max-age=0');
}

// Hanya admin yang boleh lewat. Petugas mendapat halaman "Akses Ditolak".
function wajib_admin(): void
{
    wajib_login();      // 1. pastikan sudah login
    if (!is_admin()) {  // 2. pastikan role-nya admin
        tolak_akses();
    }
}

// Menampilkan halaman 403 (Akses Ditolak) di dalam layout, lalu berhenti
function tolak_akses(): void
{
    http_response_code(403);
    $pageTitle  = 'Akses Ditolak';
    $activeMenu = '';
    require __DIR__ . '/header.php';
    ?>
    <section class="card forbidden">
        <div class="forbidden-icon">⛔</div>
        <h2>Akses ditolak (403)</h2>
        <p>Halaman atau aksi ini hanya untuk <b>admin</b>.
           Kamu login sebagai <b><?= e(user_login()['role']) ?></b>.</p>
        <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary">← Kembali ke Dashboard</a>
    </section>
    <?php
    require __DIR__ . '/footer.php';
    exit;
}

// -----------------------------------------------------
// 4. Mengingat halaman tujuan (agar setelah login kembali ke sana)
// -----------------------------------------------------

function ingat_halaman_tujuan(): void
{
    $alamat = $_SERVER['REQUEST_URI'] ?? '';

    // Hanya permintaan GET, dan hanya alamat di dalam aplikasi kita sendiri
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && str_starts_with($alamat, BASE_URL . '/')) {
        // Contoh: /inventory/barang/?hal=2  ->  disimpan /barang/?hal=2
        $_SESSION['halaman_tujuan'] = substr($alamat, strlen(BASE_URL));
    }
}

function ambil_halaman_tujuan(): string
{
    $tujuan = $_SESSION['halaman_tujuan'] ?? '/index.php';
    unset($_SESSION['halaman_tujuan']);
    return $tujuan;
}

// -----------------------------------------------------
// 5. Kunci sementara setelah gagal login berulang kali
// -----------------------------------------------------

// Sisa detik kunci. 0 = tidak sedang dikunci.
function sisa_waktu_kunci(): int
{
    return max(0, ($_SESSION['login_kunci_sampai'] ?? 0) - time());
}

// Menambah hitungan gagal. Gagal ke-5 -> dikunci 60 detik.
function catat_login_gagal(): void
{
    $_SESSION['login_gagal'] = ($_SESSION['login_gagal'] ?? 0) + 1;

    if ($_SESSION['login_gagal'] >= MAKS_GAGAL_LOGIN) {
        $_SESSION['login_kunci_sampai'] = time() + LAMA_KUNCI_LOGIN;
        $_SESSION['login_gagal']        = 0;
    }
}