# SI Inventory Barang

Sistem Informasi Inventory Barang berbasis PHP native dan MySQL.
Proyek praktikum mata kuliah **Praktek Pemrograman WEB II** — Politeknik Bisnis Indonesia.

## Fitur (Pertemuan 10)

- Koneksi database dengan PDO
- Dashboard ringkasan stok dan daftar stok menipis
- Daftar seluruh data barang dari database
- Daftar kategori beserta jumlah barang


## Teknologi

- PHP 8 (XAMPP)
- MySQL / MariaDB
- HTML dan CSS

## Cara Menjalankan

1. Salin folder `inventory` ke `C:\xampp\htdocs\`
2. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel
3. Buka `http://localhost/phpmyadmin`, lalu impor file `database/db_inventorybrg.sql`
4. Buka `http://localhost/inventory`

## Fitur (Pertemuan 11)

- Tambah data barang dengan validasi server-side
- Ubah data barang (stok hanya berubah lewat transaksi)
- Semua query yang memuat input memakai prepared statement (aman dari SQL injection)
- Flash message dan pola Post/Redirect/Get
- Perlindungan CSRF dengan token

## Fitur (Pertemuan 12)

- Hapus data barang lewat POST + token CSRF + konfirmasi
- Barang yang sudah memiliki riwayat transaksi tidak bisa dihapus (foreign key ON DELETE RESTRICT)
- Pencarian kode/nama barang dengan LIKE ber-parameter (prepared statement)
- Filter barang per kategori
- Pagination 5 barang per halaman dengan COUNT, LIMIT, dan OFFSET

## Fitur (Pertemuan 13)

- Login berbasis tabel users dengan password_verify() dan prepared statement
- Session aman: ID session diganti setelah login, cookie HttpOnly + SameSite, logout otomatis setelah 30 menit tidak aktif
- Kunci sementara 60 detik setelah 5 kali gagal login
- Logout lewat POST + token CSRF
- Semua halaman dilindungi auth guard (wajib_login)
- Hak akses admin dan petugas (wajib_admin): hanya admin yang bisa menghapus barang dan membuka data pengguna
- Layout modular (header, sidebar, footer) dan dashboard sesuai pengguna yang login

## Akun Demo

| Username | Password   | Role    |
|----------|------------|---------|
| admin    | admin123   | admin   |
| petugas  | petugas123 | petugas |
## Identitas

- Nama: Welly ramadhani
- NIM: 25110084
- Kelas: TK Grup D