<?php
// =====================================================
// index.php — Dashboard (ringkasan data dari database)
// Pertemuan 13: + wajib login, sambutan pengguna,
//               kartu Pengguna (khusus admin), transaksi terakhir
// =====================================================
require __DIR__ . '/config/app.php';
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/auth.php';
wajib_login();

$pageTitle = 'Dashboard';
$activeMenu = 'dashboard';
$user = user_login();

// 1. Ringkasan. fetchColumn() mengambil SATU nilai saja.
$totalBarang = $pdo->query("SELECT COUNT(*) FROM barang")->fetchColumn();
$totalKategori = $pdo->query("SELECT COUNT(*) FROM kategori")->fetchColumn();
$totalStok = $pdo->query("SELECT COALESCE(SUM(stok), 0) FROM barang")->fetchColumn();
$nilaiStok = $pdo->query("SELECT COALESCE(SUM(harga * stok), 0) FROM barang")->fetchColumn();

// Jumlah pengguna hanya dihitung jika yang login admin
$totalPengguna = is_admin() ? $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() : 0;

// 2. Barang yang stoknya sudah mencapai / di bawah batas minimum
$sqlMenipis = "SELECT b.kode_barang, b.nama_barang, k.nama_kategori,
                      b.satuan, b.stok, b.stok_minimum
               FROM barang b
               JOIN kategori k ON k.id = b.kategori_id
               WHERE b.stok <= b.stok_minimum
               ORDER BY b.stok ASC";
$stokMenipis = $pdo->query($sqlMenipis)->fetchAll();

// 3. Lima transaksi terakhir + nama barang + nama pengguna yang mencatat
$sqlTransaksi = "SELECT t.kode_transaksi, t.jenis, t.tanggal, t.jumlah,
                        b.nama_barang, b.satuan, u.nama AS nama_pencatat
                 FROM transaksi t
                 JOIN barang b ON b.id = t.barang_id
                 JOIN users  u ON u.id = t.user_id
                 ORDER BY t.tanggal DESC, t.id DESC
                 LIMIT 5";
$transaksiTerakhir = $pdo->query($sqlTransaksi)->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<section class="card welcome">
    <h2>👋 Halo, <?= e($user['nama']) ?>!</h2>
    <p>
        Kamu login sebagai
        <span class="badge <?= is_admin() ? 'badge-info' : 'badge-success' ?>"><?= e($user['role']) ?></span>
        sejak pukul <b><?= date('H:i', $_SESSION['waktu_login']) ?> WIB</b>.
    </p>
    <?php if (!is_admin()): ?>
        <p>Sebagai petugas, kamu dapat melihat data serta menambah dan mengubah barang.
            Menghapus barang dan mengelola pengguna hanya bisa dilakukan admin.</p>
    <?php endif; ?>
</section>

<section class="stats">
    <div class="stat-card">
        <div class="stat-icon blue">📋</div>
        <div>
            <div class="stat-label">Total Jenis Barang</div>
            <div class="stat-value"><?= angka($totalBarang) ?></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon teal">🏷️</div>
        <div>
            <div class="stat-label">Kategori</div>
            <div class="stat-value"><?= angka($totalKategori) ?></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon amber">📦</div>
        <div>
            <div class="stat-label">Total Stok (unit)</div>
            <div class="stat-value"><?= angka($totalStok) ?></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">💰</div>
        <div>
            <div class="stat-label">Nilai Persediaan</div>
            <div class="stat-value small"><?= rupiah($nilaiStok) ?></div>
        </div>
    </div>
    <?php if (is_admin()): ?>
        <div class="stat-card">
            <div class="stat-icon blue">👤</div>
            <div>
                <div class="stat-label">Pengguna</div>
                <div class="stat-value"><?= angka($totalPengguna) ?></div>
            </div>
        </div>
    <?php endif; ?>
</section>

<section class="card">
    <div class="card-header">
        <h2>⚠️ Stok Menipis</h2>
        <span class="badge badge-danger"><?= count($stokMenipis) ?> barang</span>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th class="text-right">Stok</th>
                    <th class="text-right">Minimum</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($stokMenipis) === 0): ?>
                    <tr>
                        <td colspan="5" class="empty">Semua stok aman 👍</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($stokMenipis as $b): ?>
                    <tr>
                        <td><span class="code"><?= e($b['kode_barang']) ?></span></td>
                        <td><?= e($b['nama_barang']) ?></td>
                        <td><?= e($b['nama_kategori']) ?></td>
                        <td class="text-right text-danger"><b><?= angka($b['stok']) ?></b> <?= e($b['satuan']) ?></td>
                        <td class="text-right"><?= angka($b['stok_minimum']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="card">
    <div class="card-header">
        <h2>🔄 Transaksi Terakhir</h2>
        <span class="badge badge-info"><?= count($transaksiTerakhir) ?> transaksi</span>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Barang</th>
                    <th class="text-right">Jumlah</th>
                    <th>Dicatat oleh</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($transaksiTerakhir) === 0): ?>
                    <tr>
                        <td colspan="6" class="empty">Belum ada transaksi. Fitur transaksi dibuat di pertemuan 14.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($transaksiTerakhir as $t): ?>
                    <tr>
                        <td><span class="code"><?= e($t['kode_transaksi']) ?></span></td>
                        <td><?= date('d-m-Y', strtotime($t['tanggal'])) ?></td>
                        <td>
                            <?php if ($t['jenis'] === 'masuk'): ?>
                                <span class="badge badge-success">Masuk</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Keluar</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e($t['nama_barang']) ?></td>
                        <td class="text-right"><?= angka($t['jumlah']) ?>     <?= e($t['satuan']) ?></td>
                        <td><?= e($t['nama_pencatat']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>