<?php
/**
 * Layout panel staf gudang & admin.
 * Menu disusun dari daftar di bawah dan hanya menampilkan tautan yang boleh dibuka peran
 * pengguna (aturan aksesnya sendiri tetap dijaga hook Penjaga_akses).
 * Di bawah 992px sidebar berubah menjadi bar atas dengan menu lipat.
 */
$admin = $pengguna->role === 'admin';
$uri = uri_string();
$menu = array(
	array('Toko', array(
		array('panel', 'Dashboard', NULL, TRUE),
		array('panel/pesanan', $admin ? 'Pesanan' : 'Antrean pengiriman', $perlu_dikirim, TRUE),
		array('panel/pembayaran', 'Verifikasi pembayaran', $perlu_verifikasi, $admin),
	)),
	array('Katalog', array(
		array('panel/produk', 'Produk', NULL, $admin),
		array('panel/kategori', 'Kategori', NULL, $admin),
	)),
	array('Pengguna', array(
		array('panel/pengguna', 'Pengguna', NULL, $admin),
		array('panel/riwayat-masuk', 'Riwayat masuk', NULL, $admin),
	)),
	array('Toko & laporan', array(
		array('panel/laporan', 'Laporan', NULL, $admin),
		array('panel/pengaturan', 'Pengaturan toko', NULL, $admin),
	)),
);
$aktif = function ($url) use ($uri) {
	return $url === 'panel' ? ($uri === 'panel' || $uri === 'panel/dashboard') : ($uri === $url || strpos($uri, $url.'/') === 0);
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= html_escape($title) ?></title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?= base_url('assets/css/shopease.css') ?>" rel="stylesheet">
</head>
<body class="panel-body">
<div class="panel-wrap">
	<aside class="panel-side">
		<div class="d-flex align-items-center justify-content-between">
			<a class="brand text-white" href="<?= site_url('panel') ?>"><span class="brand-mark brand-mark-terang"><span></span></span>ShopEase</a>
			<button class="panel-toggle d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#menuPanel" aria-controls="menuPanel" aria-expanded="false">Menu</button>
		</div>
		<div class="panel-peran"><?= $admin ? 'Panel admin' : 'Panel gudang' ?></div>
		<nav class="collapse d-lg-block" id="menuPanel" aria-label="Menu panel">
			<?php foreach ($menu as $grup): ?>
				<?php $item = array_filter($grup[1], function ($m) { return $m[3]; }); if ( ! $item) continue; ?>
				<div class="panel-grup"><?= $grup[0] ?></div>
				<?php foreach ($item as $m): ?>
					<a class="panel-link<?= $aktif($m[0]) ? ' aktif' : '' ?>" href="<?= site_url($m[0]) ?>"<?= $aktif($m[0]) ? ' aria-current="page"' : '' ?>>
						<span><?= $m[1] ?></span><?php if ($m[2]): ?><span class="panel-badge"><?= $m[2] ?></span><?php endif; ?>
					</a>
				<?php endforeach; ?>
			<?php endforeach; ?>
			<div class="panel-grup">Akun</div>
			<a class="panel-link" href="<?= base_url() ?>">Lihat toko</a>
			<a class="panel-link" href="<?= site_url('akun') ?>">Akun saya</a>
			<?= form_open('logout') ?><button type="submit" class="panel-link panel-keluar">Keluar</button><?= form_close() ?>
			<div class="panel-user"><?= html_escape($pengguna->name) ?><br><?= badge_peran($pengguna->role) ?></div>
		</nav>
	</aside>

	<main class="panel-main" id="isi">
		<?php foreach (array('sukses' => 'ok', 'info' => 'info', 'galat' => 'galat') as $kunci => $jenis): ?>
			<?php if ($pesan = $this->session->flashdata($kunci)): ?>
				<div class="pesan pesan-<?= $jenis ?>" role="<?= $jenis === 'galat' ? 'alert' : 'status' ?>"><?= html_escape($pesan) ?></div>
			<?php endif; ?>
		<?php endforeach; ?>
		<?= $content ?>
		<footer class="panel-footer">ShopEase · Tugas 10 PBKK · CodeIgniter <?= CI_VERSION ?> · dimuat {elapsed_time} detik</footer>
	</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
	// pratinjau foto sebelum diunggah: <input type="file" data-pratinjau="idImg">
	document.querySelectorAll('[data-pratinjau]').forEach(function (inp) {
		inp.addEventListener('change', function () {
			if (inp.files[0]) document.getElementById(inp.dataset.pratinjau).src = URL.createObjectURL(inp.files[0]);
		});
	});
	// slug otomatis dari nama selama slug belum diubah manual: <input data-slug-dari="idNama">
	document.querySelectorAll('[data-slug-dari]').forEach(function (slug) {
		var nama = document.getElementById(slug.dataset.slugDari), manual = slug.value !== '';
		slug.addEventListener('input', function () { manual = true; });
		nama.addEventListener('input', function () {
			if (!manual) slug.value = nama.value.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
		});
	});
</script>
</body>
</html>
