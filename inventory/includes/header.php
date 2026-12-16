<?php
// =====================================================
// includes/header.php — bagian atas setiap halaman
// Pertemuan 13: sidebar dipindah ke includes/sidebar.php (layout modular)
// Variabel yang harus diisi sebelum file ini dipanggil:
//   $pageTitle  : judul halaman
//   $activeMenu : menu yang aktif (dashboard, barang, kategori, users)
// File yang harus sudah dipanggil: includes/functions.php dan includes/auth.php
// =====================================================
require_once __DIR__ . '/csrf.php';   // untuk token di tombol Keluar
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>

<body>
    <div class="layout">

        <?php require __DIR__ . '/sidebar.php'; ?>

        <main class="content">
            <header class="topbar">
                <h1><?= e($pageTitle) ?></h1>
                <span class="topbar-date"><?= date('d-m-Y') ?></span>
            </header>

            <?php // Flash message (pertemuan 11): tampil sekali, lalu otomatis terhapus ?>
            <?php $pesanFlash = flash(); ?>
            <?php if ($pesanFlash): ?>
                <div class="alert alert-<?= e($pesanFlash['jenis']) ?>">
                    <?= e($pesanFlash['pesan']) ?>
                </div>
            <?php endif; ?>