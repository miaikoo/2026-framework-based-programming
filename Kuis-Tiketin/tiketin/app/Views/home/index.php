<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<section class="container">
    <div class="hero">
        <div class="hero-body">
            <h1>Pilih acaranya, simpan tiketnya di ponsel.</h1>
            <p>Dari seminar sampai konser. Cek sisa tiket, pesan online, lalu masuk dengan QR Code.</p>
            <form class="search" action="<?= site_url() ?>#acara" method="get" role="search">
                <label class="visually-hidden" for="q">Nama acara atau kota</label>
                <input id="q" name="q" type="search" maxlength="80" value="<?= esc($q, 'attr') ?>" placeholder="Nama acara atau kota">
                <label class="visually-hidden" for="kategori">Kategori</label>
                <select id="kategori" name="kategori">
                    <option value="">Semua kategori</option>
                    <?php foreach ($categories as $key => $c): ?>
                    <option value="<?= $key ?>" <?= $category === $key ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                    <?php endforeach ?>
                </select>
                <button class="btn btn-accent" type="submit">Cari acara</button>
            </form>
        </div>
        <aside class="hero-stub" aria-label="Acara terdekat">
            <p>Acara terdekat</p>
            <h2><?= esc($next['event_name']) ?></h2>
            <p><?= tanggal($next['event_date']) ?><br><?= $next['start_time'] ?> WIB, <?= esc($next['venue']) ?></p>
            <img src="<?= base_url('assets/img/qr-contoh.svg') ?>" width="120" height="120" alt="Contoh QR Code e-ticket">
            <button type="button" class="stub-link" data-bs-toggle="modal" data-bs-target="#acara-<?= $next['slug'] ?>">Lihat tiket</button>
        </aside>
    </div>
</section>

<nav class="container cats" id="acara" aria-label="Kategori acara">
    <a href="<?= site_url() ?>#acara" <?= $filtered ? '' : 'aria-current="true"' ?>><i class="bi bi-grid" aria-hidden="true"></i>Semua acara</a>
    <?php foreach ($categories as $key => $c): ?>
    <a href="<?= site_url() ?>?kategori=<?= $key ?>#acara" <?= $category === $key ? 'aria-current="true"' : '' ?>><i class="bi bi-<?= $c['icon'] ?>" aria-hidden="true"></i><?= esc($c['name']) ?> <small><span class="visually-hidden">, jumlah acara </span><?= $counts[$key] ?? 0 ?></small></a>
    <?php endforeach ?>
</nav>

<?php if ($filtered): ?>
<section class="container block">
    <div class="block-head">
        <h2><?= $results ? count($results) . ' acara ditemukan' : 'Tidak ada acara yang cocok' ?></h2>
        <a href="<?= site_url() ?>#acara">Hapus filter</a>
    </div>
    <?php if ($results): ?>
    <div class="rows"><?php foreach ($results as $e) { echo view('home/_row', ['e' => $e]); } ?></div>
    <?php else: ?>
    <p class="empty">Coba kata yang lebih pendek, nama kota, atau pilih kategori lain.</p>
    <?php endif ?>
</section>
<?php else: ?>
<section class="container block">
    <h2>Paling banyak dipesan</h2>
    <div class="popular">
        <?php foreach ($popular as $e): ?>
        <article>
            <?= view('home/_poster', ['type' => $e['category']]) ?>
            <div class="pop-text">
                <h3><button type="button" data-bs-toggle="modal" data-bs-target="#acara-<?= $e['slug'] ?>"><?= esc($e['event_name']) ?></button></h3>
                <p><?= tanggal($e['event_date']) ?><br><?= esc($e['venue']) ?>, <?= esc($e['address']) ?></p>
                <p class="pop-price">Mulai <b><?= rupiah($e['price_from']) ?></b></p>
            </div>
        </article>
        <?php endforeach ?>
    </div>
</section>
<section class="container block">
    <h2>Baru ditambahkan</h2>
    <div class="rows"><?php foreach ($latest as $e) { echo view('home/_row', ['e' => $e]); } ?></div>
</section>
<?php endif ?>

<section class="steps" id="cara-pesan">
    <div class="container">
        <h2>Cara memesan tiket</h2>
        <ol>
            <li><h3>Pilih tiket</h3><p>Tentukan acara, kategori tiket, dan jumlahnya. Sisa tiket selalu terlihat.</p></li>
            <li><h3>Isi data peserta</h3><p>Tiketmu disimpan 15 menit, jadi tidak diambil orang lain selagi kamu membayar.</p></li>
            <li><h3>Bayar</h3><p>Pakai virtual account, QRIS, e-wallet, atau transfer bank.</p></li>
            <li><h3>Tunjukkan QR</h3><p>E-ticket terbit setelah pembayaran terverifikasi. Satu QR untuk satu kali masuk.</p></li>
        </ol>
    </div>
</section>

<section class="container organizer" id="penyelenggara">
    <div>
        <h2>Punya acara? Kelola tiketnya di satu tempat.</h2>
        <p>Atur kuota dan harga, pantau pembayaran, lalu pindai tiket peserta di pintu masuk.</p>
        <a class="btn btn-main" href="<?= site_url('register') ?>">Daftar sebagai penyelenggara</a>
    </div>
    <ul>
        <li><i class="bi bi-ticket-perforated" aria-hidden="true"></i><span><strong>Kuota terjaga</strong>Penjualan berhenti saat tiket habis.</span></li>
        <li><i class="bi bi-qr-code-scan" aria-hidden="true"></i><span><strong>Check-in sekali pakai</strong>Tiket yang sudah digunakan otomatis ditolak.</span></li>
        <li><i class="bi bi-file-earmark-bar-graph" aria-hidden="true"></i><span><strong>Laporan siap unduh</strong>Penjualan dan kehadiran dalam PDF atau Excel.</span></li>
    </ul>
</section>

<?php foreach ($events as $e) { echo view('home/_modal', ['e' => $e]); } ?>
<?= $this->endSection() ?>
