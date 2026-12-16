-- =====================================================
-- database/data_uji_p12.sql — data uji Pertemuan 12
-- Menambah barang agar pagination terlihat, dan 2 transaksi
-- uji agar fitur "tidak bisa dihapus" bisa dicoba.
-- Aman diimpor berulang kali (INSERT IGNORE: data yang
-- kodenya sudah ada akan dilewati, tidak dobel).
-- =====================================================
USE db_inventorybrg;

-- 1. Barang tambahan (BRG-009 dan BRG-010 ikut dicantumkan:
--    jika sudah ada dari Pertemuan 11, baris itu dilewati)
INSERT IGNORE INTO barang
    (kode_barang, nama_barang, kategori_id, satuan, harga, stok, stok_minimum)
VALUES
('BRG-009', 'Stapler Besar',            1, 'unit',    45000,  7, 2),
('BRG-010', 'Map Kancing',              1, 'unit',     3000, 20, 5),
('BRG-011', 'Spidol Whiteboard Hitam',  1, 'pak',     27000,  9, 3),
('BRG-012', 'Penghapus Papan Tulis',    1, 'unit',    12000,  5, 2),
('BRG-013', 'Keyboard USB',             2, 'unit',    95000,  6, 2),
('BRG-014', 'Kabel HDMI 1,5 m',         2, 'unit',    45000,  3, 2),
('BRG-015', 'Baterai AA isi 4',         2, 'pak',     28000, 12, 4),
('BRG-016', 'Sapu Ijuk',                3, 'unit',    25000,  4, 2),
('BRG-017', 'Sabun Cuci Tangan 500ml',  3, 'botol',   23000,  8, 3),
('BRG-018', 'Kopi Bubuk 200g',          4, 'bungkus', 26000,  7, 3),
('BRG-019', 'Teh Celup isi 25',         4, 'kotak',    9000, 15, 5),
('BRG-020', 'Gula Pasir 1 kg',          4, 'bungkus', 17500,  2, 4);

-- 2. Dua transaksi uji (dicatat atas nama akun admin).
--    Barang BRG-001 dan BRG-004 jadi "punya riwayat transaksi",
--    sehingga keduanya TIDAK BOLEH bisa dihapus.
--    Catatan: transaksi uji ini tidak mengubah stok. Transaksi
--    sungguhan (yang mengubah stok) dibuat di Pertemuan 14.
INSERT IGNORE INTO transaksi
    (kode_transaksi, jenis, tanggal, barang_id, jumlah, keterangan, user_id)
SELECT 'TRX-UJI-001', 'masuk', CURDATE(), b.id, 10, 'Data uji pertemuan 12', u.id
FROM barang b, users u
WHERE b.kode_barang = 'BRG-001' AND u.username = 'admin';

INSERT IGNORE INTO transaksi
    (kode_transaksi, jenis, tanggal, barang_id, jumlah, keterangan, user_id)
SELECT 'TRX-UJI-002', 'keluar', CURDATE(), b.id, 1, 'Data uji pertemuan 12', u.id
FROM barang b, users u
WHERE b.kode_barang = 'BRG-004' AND u.username = 'admin';