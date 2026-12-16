<?php
// =====================================================
// users/index.php — daftar pengguna (KHUSUS ADMIN)
// Pertemuan 13: dijaga wajib_admin(). Petugas mendapat halaman 403.
// =====================================================
require __DIR__ . '/../config/app.php';
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/auth.php';
wajib_admin();   // ← bukan wajib_login(): halaman ini hanya untuk admin

$pageTitle  = 'Data Pengguna';
$activeMenu = 'users';
$idSaya     = user_login()['id'];

// Kolom password TIDAK diambil, karena tidak dibutuhkan untuk tampilan
$sql = 'SELECT id, nama, username, role, created_at
        FROM users
        ORDER BY nama ASC';
$daftarUser = $pdo->query($sql)->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <div class="card-header">
        <h2>Daftar Pengguna</h2>
        <span class="badge badge-info"><?= count($daftarUser) ?> pengguna</span>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Tanggal Dibuat</th>
                </tr>
            </thead>
            <tbody>
            <?php if (count($daftarUser) === 0): ?>
                <tr><td colspan="5" class="empty">Belum ada data pengguna.</td></tr>
            <?php endif; ?>

            <?php foreach ($daftarUser as $i => $u): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                        <?= e($u['nama']) ?>
                        <?php if ((int) $u['id'] === $idSaya): ?>
                            <small class="form-hint">(kamu)</small>
                        <?php endif; ?>
                    </td>
                    <td><span class="code"><?= e($u['username']) ?></span></td>
                    <td>
                        <span class="badge <?= $u['role'] === 'admin' ? 'badge-info' : 'badge-success' ?>">
                            <?= e($u['role']) ?>
                        </span>
                    </td>
                    <td><?= date('d-m-Y H:i', strtotime($u['created_at'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>