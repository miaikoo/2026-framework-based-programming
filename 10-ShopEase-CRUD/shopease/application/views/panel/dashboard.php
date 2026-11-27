<?php $admin = $pengguna->role === 'admin'; ?>
<h1 class="panel-judul">Halo, <?= html_escape(strtok($pengguna->name, ' ')) ?></h1>
<p class="text-steel"><?= $admin ? 'Ringkasan toko hari ini.' : 'Antrean pengiriman: pesanan yang sudah dibayar dan menunggu dikemas.' ?></p>

<?php if ($admin && ! $checkout_siap): ?>
	<div class="pesan pesan-galat">Checkout pelanggan sedang <b>ditutup</b> karena rekening tujuan atau kurir belum diatur. <a href="<?= site_url('panel/pengaturan') ?>">Buka pengaturan toko</a></div>
<?php endif; ?>

<div class="angka-grid">
	<?php if ($admin): ?>
		<a class="angka<?= $per_status['menunggu_verifikasi'] ? ' angka-waspada' : '' ?>" href="<?= site_url('panel/pembayaran') ?>"><b><?= $per_status['menunggu_verifikasi'] ?></b><span>bukti transfer perlu diperiksa</span></a>
	<?php endif; ?>
	<a class="angka<?= $per_status['diproses'] ? ' angka-waspada' : '' ?>" href="<?= site_url('panel/pesanan?status=diproses') ?>"><b><?= $per_status['diproses'] ?></b><span>perlu dikemas & dikirim</span></a>
	<a class="angka" href="<?= site_url('panel/pesanan?status=dikirim') ?>"><b><?= $per_status['dikirim'] ?></b><span>dalam pengiriman</span></a>
	<?php if ($admin): ?>
		<div class="angka"><b><?= rupiah($dibayar->omzet) ?></b><span>omzet dari <?= $dibayar->n ?> pesanan dibayar</span></div>
		<a class="angka" href="<?= site_url('panel/produk') ?>"><b><?= $produk->aktif ?> / <?= $produk->total ?></b><span>produk aktif</span></a>
		<a class="angka" href="<?= site_url('panel/pengguna?peran=customer') ?>"><b><?= $pelanggan ?></b><span>pelanggan</span></a>
	<?php else: ?>
		<a class="angka" href="<?= site_url('panel/pesanan?status=selesai') ?>"><b><?= $per_status['selesai'] ?></b><span>selesai</span></a>
	<?php endif; ?>
</div>

<div class="row g-4 mt-1">
	<div class="col-xl-7">
		<?php if ($admin && $verifikasi): ?>
			<section class="kotak mb-4">
				<div class="d-flex justify-content-between align-items-baseline"><h2 class="h5">Menunggu verifikasi</h2><a class="small" href="<?= site_url('panel/pembayaran') ?>">Periksa semua</a></div>
				<ul class="daftar-orang">
					<?php foreach (array_slice($verifikasi, 0, 4) as $b): ?>
						<li><span class="flex-grow-1"><b><?= $b->kode ?></b><small class="d-block text-steel"><?= html_escape($b->pelanggan) ?> · <?= html_escape($b->bank_tujuan) ?></small></span>
							<span class="text-end"><b><?= rupiah($b->jumlah) ?></b><small class="d-block <?= (int) $b->jumlah === (int) $b->total ? 'text-steel' : 'masalah' ?>">total <?= rupiah($b->total) ?></small></span></li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>
		<section class="kotak">
			<h2 class="h5">Aktivitas pesanan terakhir</h2>
			<ul class="daftar-orang">
				<?php foreach ($aktivitas as $a): ?>
					<li>
						<span class="flex-grow-1"><b><?= $a->kode ?></b> <?= badge_status($a->ke) ?><small class="d-block text-steel"><?= html_escape((string) $a->catatan) ?></small></span>
						<span class="text-end small text-steel"><?= html_escape($a->pelaku ?: 'sistem') ?><br><?= waktu_lalu($a->created_at) ?></span>
					</li>
				<?php endforeach; ?>
				<?php if ( ! $aktivitas): ?><li class="text-steel">Belum ada aktivitas.</li><?php endif; ?>
			</ul>
		</section>
	</div>
	<div class="col-xl-5">
		<section class="kotak">
			<h2 class="h5">Stok ≤ <?= $batas_stok ?></h2>
			<ul class="daftar-orang">
				<?php foreach ($menipis as $p): ?>
					<li>
						<img src="<?= base_url('assets/img/produk/'.$p->gambar) ?>" alt="" class="thumb-kecil">
						<span class="flex-grow-1"><b><?= html_escape($p->nama) ?></b><small class="d-block text-steel"><?= html_escape($p->kategori) ?></small></span>
						<span class="stok<?= $p->stok <= 3 ? ' stok-kritis' : '' ?>"><?= $p->stok ?> unit</span>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php if ($admin): ?><a class="small" href="<?= site_url('panel/produk') ?>">Ubah stok di daftar produk</a><?php endif; ?>
		</section>
	</div>
</div>
