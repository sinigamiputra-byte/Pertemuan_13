<?php
// =====================================================
// barang/index.php — daftar barang
// Pertemuan 12: + pencarian, filter kategori, pagination, dan tombol Hapus
// =====================================================
require __DIR__ . '/../config/app.php';
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/csrf.php';     // untuk token di form hapus
require __DIR__ . '/_fungsi.php';              // untuk daftarKategori()

$pageTitle = 'Data Barang';
$activeMenu = 'barang';

// -----------------------------------------------------
// 1. Baca input dari URL. Contoh: index.php?cari=pulpen&kategori=1&hal=2
// -----------------------------------------------------
$cari = mb_substr(inputGet('cari'), 0, 50);   // kata kunci, maksimal 50 karakter
$kategoriId = (int) inputGet('kategori');           // 0 = semua kategori
$halaman = (int) inputGet('hal');                // nomor halaman yang diminta
$perHalaman = 5;                                    // jumlah barang per halaman

if ($halaman < 1) {
    $halaman = 1;                                   // hal kosong, 0, minus, atau "abc" -> 1
}

// -----------------------------------------------------
// 2. Susun bagian WHERE sesuai pencarian dan filter.
//    $where  = potongan SQL yang KITA tulis sendiri (aman)
//    $params = nilai dari pengguna, dikirim terpisah lewat execute()
// -----------------------------------------------------
$where = [];
$params = [];

if ($cari !== '') {
    // addcslashes: tanda % dan _ yang diketik pengguna dicari apa adanya
    $pola = '%' . addcslashes($cari, '%_\\') . '%';
    $where[] = '(b.kode_barang LIKE ? OR b.nama_barang LIKE ?)';
    $params[] = $pola;      // untuk ? pertama (kode)
    $params[] = $pola;      // untuk ? kedua (nama)
}

if ($kategoriId > 0) {
    $where[] = 'b.kategori_id = ?';
    $params[] = $kategoriId;
}

// Contoh hasil: "WHERE (b.kode_barang LIKE ? OR b.nama_barang LIKE ?) AND b.kategori_id = ?"
$sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// -----------------------------------------------------
// 3. Hitung jumlah barang yang cocok, lalu hitung halaman
// -----------------------------------------------------
$stmt = $pdo->prepare("SELECT COUNT(*) FROM barang b $sqlWhere");
$stmt->execute($params);
$totalData = (int) $stmt->fetchColumn();

$totalHalaman = (int) ceil($totalData / $perHalaman);
if ($totalHalaman < 1) {
    $totalHalaman = 1;                  // data kosong tetap dianggap 1 halaman
}
if ($halaman > $totalHalaman) {
    $halaman = $totalHalaman;           // hal=999 -> halaman terakhir
}
$offset = ($halaman - 1) * $perHalaman; // jumlah baris yang DILEWATI

// -----------------------------------------------------
// 4. Ambil barang untuk halaman ini saja (LIMIT & OFFSET)
// -----------------------------------------------------
$sql = "SELECT b.id, b.kode_barang, b.nama_barang, k.nama_kategori,
               b.satuan, b.harga, b.stok, b.stok_minimum
        FROM barang b
        JOIN kategori k ON k.id = b.kategori_id
        $sqlWhere
        ORDER BY b.nama_barang ASC, b.id ASC
        LIMIT $perHalaman OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$daftarBarang = $stmt->fetchAll();

// -----------------------------------------------------
// 5. Data pendukung tampilan
// -----------------------------------------------------
$kategoriList = daftarKategori($pdo);   // isi dropdown filter

// Parameter yang ikut dibawa saat pindah halaman (agar filter tidak hilang)
$parameterUrl = [];
if ($cari !== '') {
    $parameterUrl['cari'] = $cari;
}
if ($kategoriId > 0) {
    $parameterUrl['kategori'] = $kategoriId;
}
$sedangMencari = count($parameterUrl) > 0;

// Nomor baris pertama & terakhir yang tampil. Contoh: "Menampilkan 6–10 dari 20"
$nomorAwal = $offset + 1;
$nomorAkhir = $offset + count($daftarBarang);

require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <div class="card-header">
        <h2>Daftar Barang</h2>
        <div class="header-actions">
            <span class="badge badge-info"><?= angka($totalData) ?> barang</span>
            <a href="<?= BASE_URL ?>/barang/tambah.php" class="btn btn-primary btn-sm">+ Tambah Barang</a>
        </div>
    </div>

    <!-- Form pencarian & filter. method="get" = kata kunci tampil di alamat URL -->
    <form method="get" action="<?= BASE_URL ?>/barang/index.php" class="toolbar">
        <input type="search" name="cari" maxlength="50" class="form-control input-cari" value="<?= e($cari) ?>"
            placeholder="Cari kode atau nama barang...">

        <select name="kategori" class="form-control">
            <option value="0">Semua kategori</option>
            <?php foreach ($kategoriList as $k): ?>
                <option value="<?= (int) $k['id'] ?>" <?= (int) $k['id'] === $kategoriId ? 'selected' : '' ?>>
                    <?= e($k['nama_kategori']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn btn-primary">🔍 Cari</button>

        <?php if ($sedangMencari): ?>
            <a href="<?= BASE_URL ?>/barang/index.php" class="btn btn-light">✖ Reset</a>
        <?php endif; ?>
    </form>

    <?php if ($totalData > 0): ?>
        <div class="info-hasil">
            Menampilkan <b><?= $nomorAwal ?>–<?= $nomorAkhir ?></b> dari <b><?= angka($totalData) ?></b> barang
            <?php if ($cari !== ''): ?>
                untuk kata kunci “<b><?= e($cari) ?></b>”
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th class="text-right">Harga</th>
                    <th class="text-right">Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($totalData === 0): ?>
                    <tr>
                        <td colspan="9" class="empty">
                            <?php if ($sedangMencari): ?>
                                Tidak ada barang yang cocok. Coba kata kunci lain atau klik <b>Reset</b>.
                            <?php else: ?>
                                Belum ada data barang.
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($daftarBarang as $i => $b): ?>
                    <?php $menipis = (int) $b['stok'] <= (int) $b['stok_minimum']; ?>
                    <tr>
                        <td><?= $offset + $i + 1 ?></td>
                        <td><span class="code"><?= e($b['kode_barang']) ?></span></td>
                        <td><?= e($b['nama_barang']) ?></td>
                        <td><?= e($b['nama_kategori']) ?></td>
                        <td><?= e($b['satuan']) ?></td>
                        <td class="text-right"><?= rupiah($b['harga']) ?></td>
                        <td class="text-right"><?= angka($b['stok']) ?></td>
                        <td>
                            <?php if ($menipis): ?>
                                <span class="badge badge-danger">Menipis</span>
                            <?php else: ?>
                                <span class="badge badge-success">Aman</span>
                            <?php endif; ?>
                        </td>
                        <td>
                                                   <div class="aksi">
                            <a href="<?= BASE_URL ?>/barang/edit.php?id=<?= (int) $b['id'] ?>"
                               class="btn btn-light btn-sm">✏️ Ubah</a>

                            <?php if (is_admin()): ?>
                                <!-- Tombol Hapus hanya untuk admin (pertemuan 13) -->
                                <form method="post" action="<?= BASE_URL ?>/barang/hapus.php" class="form-hapus"
                                      data-nama="<?= e($b['kode_barang'] . ' - ' . $b['nama_barang']) ?>"
                                      onsubmit="return confirm('Yakin menghapus barang ' + this.dataset.nama + '?\nData yang dihapus tidak bisa dikembalikan.');">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">🗑️ Hapus</button>
                                </form>
                            <?php endif; ?>
                        </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalHalaman > 1): ?>
        <div class="pagination-wrap">
            <span class="form-hint">Halaman <?= $halaman ?> dari <?= $totalHalaman ?></span>

            <nav class="pagination" aria-label="Navigasi halaman">
                <?php if ($halaman > 1): ?>
                    <a class="page-link" href="<?= e(urlHalaman($halaman - 1, $parameterUrl)) ?>">« Sebelumnya</a>
                <?php else: ?>
                    <span class="page-link disabled">« Sebelumnya</span>
                <?php endif; ?>

                <?php for ($n = 1; $n <= $totalHalaman; $n++): ?>
                    <?php if ($n === $halaman): ?>
                        <span class="page-link active"><?= $n ?></span>
                    <?php else: ?>
                        <a class="page-link" href="<?= e(urlHalaman($n, $parameterUrl)) ?>"><?= $n ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($halaman < $totalHalaman): ?>
                    <a class="page-link" href="<?= e(urlHalaman($halaman + 1, $parameterUrl)) ?>">Berikutnya »</a>
                <?php else: ?>
                    <span class="page-link disabled">Berikutnya »</span>
                <?php endif; ?>
            </nav>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>