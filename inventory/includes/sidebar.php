<?php
// =====================================================
// includes/sidebar.php — menu samping + info pengguna (Pertemuan 13)
// Dipanggil dari includes/header.php, tidak dibuka langsung.
// =====================================================
$userAktif = user_login();
?>
<aside class="sidebar">
    <div class="brand">
        <span class="brand-logo">📦</span>
        <div>
            <div class="brand-name"><?= e(APP_NAME) ?></div>
            <div class="brand-sub">Inventory Barang</div>
        </div>
    </div>

    <nav class="menu">
        <div class="menu-label">Utama</div>
        <a href="<?= BASE_URL ?>/index.php" class="<?= menuAktif('dashboard', $activeMenu) ?>">
            <span>🏠</span> Dashboard
        </a>

        <div class="menu-label">Data Master</div>
        <a href="<?= BASE_URL ?>/barang/index.php" class="<?= menuAktif('barang', $activeMenu) ?>">
            <span>📋</span> Data Barang
        </a>
        <a href="<?= BASE_URL ?>/kategori/index.php" class="<?= menuAktif('kategori', $activeMenu) ?>">
            <span>🏷️</span> Kategori
        </a>

        <?php if (is_admin()): ?>
            <div class="menu-label">Administrasi</div>
            <a href="<?= BASE_URL ?>/users/index.php" class="<?= menuAktif('users', $activeMenu) ?>">
                <span>👤</span> Pengguna
            </a>
        <?php endif; ?>

        <div class="menu-label">Segera Hadir</div>
        <a class="disabled"><span>🔄</span> Transaksi <small>Mg 14</small></a>
        <a class="disabled"><span>📊</span> Laporan <small>Mg 15</small></a>
    </nav>

    <?php if ($userAktif): ?>
        <div class="user-box">
            <div class="user-avatar"><?= e(mb_strtoupper(mb_substr($userAktif['nama'], 0, 1))) ?></div>
            <div class="user-info">
                <div class="user-name"><?= e($userAktif['nama']) ?></div>
                <div class="user-role"><?= e($userAktif['username']) ?> · <?= e($userAktif['role']) ?></div>
            </div>

            <!-- Logout = form POST + token CSRF (bukan link biasa) -->
            <form method="post" action="<?= BASE_URL ?>/auth/logout.php" class="form-logout">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <button type="submit" class="btn-logout">🚪 Keluar</button>
            </form>
        </div>
    <?php endif; ?>
</aside>