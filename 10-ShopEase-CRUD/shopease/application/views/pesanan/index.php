<div class="container page-head pb-5">
	<div class="breadcrumb-se"><a href="<?= site_url('akun') ?>">Akun</a> / Pesanan saya</div>
	<h1 style="font-size:clamp(2rem,3.4vw,2.8rem)">Pesanan saya</h1>

	<?php if ( ! $pesanan): ?>
		<div class="kosong">
			<div class="ikon" aria-hidden="true">📦</div>
			<h2 class="h4 mt-2">Belum ada pesanan</h2>
			<p class="text-steel">Pesanan yang kamu buat akan muncul di sini beserta statusnya.</p>
			<a class="btn btn-se" href="<?= base_url() ?>">Mulai belanja</a>
		</div>
	<?php else: ?>
		<div class="daftar-pesanan mt-3">
			<?php foreach ($pesanan as $o): ?>
				<a class="kartu-pesanan" href="<?= site_url('pesanan/'.$o->kode) ?>">
					<span>
						<b><?= $o->kode ?></b>
						<span class="d-block small text-steel"><?= date('d M Y, H:i', strtotime($o->created_at)) ?> · <?= (int) $o->jumlah_barang ?> barang</span>
					</span>
					<span class="text-end">
						<?= badge_status($o->status) ?>
						<b class="d-block mt-1"><?= rupiah($o->total) ?></b>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
