<?php
// =====================================================
// barang/edit.php — form ubah barang + proses simpan (UPDATE)
// Dibuka lewat: edit.php?id=3
// =====================================================
require __DIR__ . '/../config/app.php';
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/_fungsi.php';

$pageTitle  = 'Ubah Barang';
$activeMenu = 'barang';

// 1. Ambil id dari URL. (int) mengubah nilai aneh, misalnya "abc", menjadi 0.
$id = (int) ($_GET['id'] ?? 0);

// 2. Muat data lama berdasarkan id (prepared statement)
$stmt = $pdo->prepare('SELECT id, kode_barang, nama_barang, kategori_id, satuan,
                              harga, stok, stok_minimum
                       FROM barang
                       WHERE id = ?');
$stmt->execute([$id]);
$barang = $stmt->fetch(); // satu baris, atau false jika tidak ada

if (!$barang) {
    flash('danger', 'Data barang tidak ditemukan.');
    redirect('/barang/index.php');
}

$data        = $barang;          // nilai awal form = data lama dari database
$stokSaatIni = $barang['stok'];  // hanya ditampilkan, tidak bisa diubah
$errors      = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();                                      // 3. tolak request palsu

    $data   = ambilInputBarang();                       // 4. ambil input baru
    $errors = validasiBarang($pdo, $data, false, $id);  // 5. validasi (abaikan id ini saat cek kode)

    if (!$errors) {
        try {
            // 6. UPDATE — kolom stok sengaja TIDAK ikut diubah
            $sql = 'UPDATE barang SET
                        kode_barang  = :kode,
                        nama_barang  = :nama,
                        kategori_id  = :kategori,
                        satuan       = :satuan,
                        harga        = :harga,
                        stok_minimum = :minimum
                    WHERE id = :id';

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'kode'     => $data['kode_barang'],
                'nama'     => $data['nama_barang'],
                'kategori' => (int) $data['kategori_id'],
                'satuan'   => $data['satuan'],
                'harga'    => (int) $data['harga'],
                'minimum'  => (int) $data['stok_minimum'],
                'id'       => $id,
            ]);

            // 7. rowCount() = jumlah baris yang BENAR-BENAR berubah
            if ($stmt->rowCount() === 0) {
                flash('info', 'Tidak ada data yang diubah pada barang ' . $data['kode_barang'] . '.');
            } else {
                flash('success', 'Barang ' . $data['kode_barang'] . ' berhasil diperbarui.');
            }
            redirect('/barang/index.php');
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $errors['kode_barang'] = 'Data bentrok dengan data lain. Periksa kode dan kategori.';
        }
    }
}

$kategoriList = daftarKategori($pdo);
$denganStok   = false;

require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <div class="card-header">
        <h2>Form Ubah Barang — <?= e($barang['kode_barang']) ?></h2>
        <a href="<?= BASE_URL ?>/barang/index.php" class="btn btn-light btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <?php if ($errors): ?>
            <div class="alert alert-danger">
                Perubahan belum tersimpan. Perbaiki isian yang bertanda merah, lalu klik Simpan lagi.
            </div>
        <?php endif; ?>

        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>