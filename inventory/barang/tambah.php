<?php
// =====================================================
// barang/tambah.php — form tambah barang + proses simpan (INSERT)
// =====================================================
require __DIR__ . '/../config/app.php';
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/_fungsi.php';

$pageTitle  = 'Tambah Barang';
$activeMenu = 'barang';

// Nilai awal form saat halaman pertama kali dibuka (GET)
$data = [
    'kode_barang'  => '',
    'nama_barang'  => '',
    'kategori_id'  => '',
    'satuan'       => '',
    'harga'        => '',
    'stok'         => '0',
    'stok_minimum' => '5',
];
$errors = [];

// Bagian ini HANYA berjalan ketika tombol Simpan ditekan (method POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();                               // 1. tolak request palsu

    $data   = ambilInputBarang();                // 2. ambil & rapikan input
    $errors = validasiBarang($pdo, $data, true); // 3. validasi format + cek database

    if (!$errors) {                              // 4. simpan jika tidak ada error
        try {
            $sql = 'INSERT INTO barang
                        (kode_barang, nama_barang, kategori_id, satuan, harga, stok, stok_minimum)
                    VALUES
                        (:kode, :nama, :kategori, :satuan, :harga, :stok, :minimum)';

            $stmt = $pdo->prepare($sql);         // template dikirim ke MySQL
            $stmt->execute([                     // nilai dikirim terpisah
                'kode'     => $data['kode_barang'],
                'nama'     => $data['nama_barang'],
                'kategori' => (int) $data['kategori_id'],
                'satuan'   => $data['satuan'],
                'harga'    => (int) $data['harga'],
                'stok'     => (int) $data['stok'],
                'minimum'  => (int) $data['stok_minimum'],
            ]);

            // 5. pesan sukses + redirect (pola Post/Redirect/Get)
            flash('success', 'Barang ' . $data['kode_barang'] . ' berhasil ditambahkan.');
            redirect('/barang/index.php');
        } catch (PDOException $e) {
            // 23000 = data bentrok dengan aturan tabel (UNIQUE / FOREIGN KEY)
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $errors['kode_barang'] = 'Data bentrok dengan data lain. Periksa kode dan kategori.';
        }
    }
}

// Jika sampai di sini: halaman dibuka biasa (GET) ATAU validasi gagal
$kategoriList = daftarKategori($pdo);
$denganStok   = true;

require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <div class="card-header">
        <h2>Form Tambah Barang</h2>
        <a href="<?= BASE_URL ?>/barang/index.php" class="btn btn-light btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <?php if ($errors): ?>
            <div class="alert alert-danger">
                Data belum tersimpan. Perbaiki isian yang bertanda merah, lalu klik Simpan lagi.
            </div>
        <?php endif; ?>

        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>