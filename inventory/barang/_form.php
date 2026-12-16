<?php
// =====================================================
// barang/_form.php — isi form barang (dipakai tambah.php dan edit.php)
// Variabel yang harus sudah ada: $data, $errors, $kategoriList, $denganStok
// =====================================================
if (!isset($data, $errors, $kategoriList, $denganStok)) {
    http_response_code(404); // file ini tidak boleh dibuka langsung
    exit;
}
?>
<form method="post" autocomplete="off">
    <!-- Token CSRF: bukti bahwa form ini berasal dari aplikasi kita -->
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

    <div class="form-grid">

        <div class="form-group">
            <label for="kode_barang">Kode Barang <span class="wajib">*</span></label>
            <input type="text" id="kode_barang" name="kode_barang" maxlength="20" required
                   class="form-control <?= kelasError($errors, 'kode_barang') ?>"
                   value="<?= e($data['kode_barang']) ?>" placeholder="Contoh: BRG-009">
            <small class="form-hint">3–20 karakter: huruf, angka, dan tanda minus (-).</small>
            <?= pesanError($errors, 'kode_barang') ?>
        </div>

        <div class="form-group">
            <label for="nama_barang">Nama Barang <span class="wajib">*</span></label>
            <input type="text" id="nama_barang" name="nama_barang" maxlength="150" required
                   class="form-control <?= kelasError($errors, 'nama_barang') ?>"
                   value="<?= e($data['nama_barang']) ?>" placeholder="Contoh: Stapler Besar">
            <?= pesanError($errors, 'nama_barang') ?>
        </div>

        <div class="form-group">
            <label for="kategori_id">Kategori <span class="wajib">*</span></label>
            <select id="kategori_id" name="kategori_id" required
                    class="form-control <?= kelasError($errors, 'kategori_id') ?>">
                <option value="">— Pilih kategori —</option>
                <?php foreach ($kategoriList as $k): ?>
                    <option value="<?= (int) $k['id'] ?>"
                        <?= (string) $k['id'] === (string) $data['kategori_id'] ? 'selected' : '' ?>>
                        <?= e($k['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= pesanError($errors, 'kategori_id') ?>
        </div>

        <div class="form-group">
            <label for="satuan">Satuan <span class="wajib">*</span></label>
            <input type="text" id="satuan" name="satuan" maxlength="20" required
                   class="form-control <?= kelasError($errors, 'satuan') ?>"
                   value="<?= e($data['satuan']) ?>" placeholder="Contoh: unit, rim, pak, botol">
            <?= pesanError($errors, 'satuan') ?>
        </div>

        <div class="form-group">
            <label for="harga">Harga (Rp) <span class="wajib">*</span></label>
            <input type="number" id="harga" name="harga" min="0" step="1" required
                   class="form-control <?= kelasError($errors, 'harga') ?>"
                   value="<?= e($data['harga']) ?>" placeholder="Contoh: 45000">
            <small class="form-hint">Tulis angka saja, tanpa titik. Contoh: 45000</small>
            <?= pesanError($errors, 'harga') ?>
        </div>

        <?php if ($denganStok): ?>
            <div class="form-group">
                <label for="stok">Stok Awal <span class="wajib">*</span></label>
                <input type="number" id="stok" name="stok" min="0" step="1" required
                       class="form-control <?= kelasError($errors, 'stok') ?>"
                       value="<?= e($data['stok']) ?>">
                <small class="form-hint">Setelah tersimpan, stok hanya berubah lewat transaksi (pertemuan 14).</small>
                <?= pesanError($errors, 'stok') ?>
            </div>
        <?php else: ?>
            <div class="form-group">
                <label>Stok Saat Ini</label>
                <div class="form-info">
                    <b><?= angka($stokSaatIni) ?></b> — stok tidak diubah di sini,
                    tetapi lewat transaksi barang masuk/keluar (pertemuan 14).
                </div>
            </div>
        <?php endif; ?>

        <div class="form-group">
            <label for="stok_minimum">Stok Minimum <span class="wajib">*</span></label>
            <input type="number" id="stok_minimum" name="stok_minimum" min="0" step="1" required
                   class="form-control <?= kelasError($errors, 'stok_minimum') ?>"
                   value="<?= e($data['stok_minimum']) ?>">
            <small class="form-hint">Jika stok ≤ angka ini, barang berlabel "Menipis".</small>
            <?= pesanError($errors, 'stok_minimum') ?>
        </div>

    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">💾 Simpan</button>
        <a href="<?= BASE_URL ?>/barang/index.php" class="btn btn-light">Batal</a>
    </div>
</form>