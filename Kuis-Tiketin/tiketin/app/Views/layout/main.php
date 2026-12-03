<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?></title>
    <meta name="description" content="Cari seminar, konser, festival, kelas, dan kegiatan komunitas. Pesan tiketnya online dan terima e-ticket dengan QR Code.">
    <meta name="theme-color" content="#123B72">
    <link rel="preload" href="<?= base_url('assets/lib/fonts/poppins-latin-700-normal.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= base_url('assets/lib/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/lib/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/tiketin.css') ?>">
</head>
<body>
<a class="visually-hidden-focusable skip" href="#konten">Langsung ke konten</a>
<header class="navbar navbar-expand-lg site-nav">
    <div class="container">
        <a class="brand" href="<?= site_url() ?>">TIKETIN</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka menu"><i class="bi bi-list" aria-hidden="true"></i></button>
        <nav class="collapse navbar-collapse" id="menu" aria-label="Utama">
            <ul class="navbar-nav mx-auto">
                <li><a class="nav-link" href="<?= site_url() ?>#acara">Acara</a></li>
                <li><a class="nav-link" href="<?= site_url() ?>#cara-pesan">Cara pesan</a></li>
                <li><a class="nav-link" href="<?= site_url() ?>#penyelenggara">Untuk penyelenggara</a></li>
            </ul>
            <div class="nav-actions">
                <a class="nav-link" href="<?= site_url('login') ?>">Masuk</a>
                <a class="btn btn-main" href="<?= site_url('register') ?>">Daftar</a>
            </div>
        </nav>
    </div>
</header>
<main id="konten"><?= $this->renderSection('content') ?></main>
<footer class="site-foot">
    <div class="container">
        <span class="brand">TIKETIN</span>
        <p>Kuis Pemrograman Berbasis Kerangka Kerja 2026. Seluruh acara adalah data contoh.</p>
        <a href="#konten">Kembali ke atas</a>
    </div>
</footer>
<script src="<?= base_url('assets/lib/bootstrap.bundle.min.js') ?>" defer></script>
</body>
</html>
