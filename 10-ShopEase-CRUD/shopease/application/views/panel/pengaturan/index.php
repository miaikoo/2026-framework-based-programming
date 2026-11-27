<?php
$v = function ($f) use ($s) { return set_value($f, $s[$f]); };
$err = function ($f) { return form_error($f) ? ' is-invalid' : ''; };
$msg = function ($f) { return form_error($f, '<div class="invalid-feedback d-block">', '</div>'); };
?>
<h1 class="panel-judul">Pengaturan toko</h1>
<p class="text-steel">Dipakai di keranjang, checkout, halaman pesanan, footer, dan halaman kontak. Perubahan langsung berlaku.</p>
<div class="pesan <?= $siap ? 'pesan-ok' : 'pesan-galat' ?>">Checkout pelanggan saat ini <b><?= $siap ? 'dibuka' : 'ditutup' ?></b><?= $siap ? '.' : ': isi minimal satu rekening tujuan dan satu kurir.' ?></div>

<?= form_open('panel/pengaturan', array('novalidate' => 'novalidate')) ?>
<div class="row g-4">
	<div class="col-xl-6">
		<section class="kotak">
			<h2 class="h5">Pengiriman</h2>
			<div class="row g-3">
				<div class="col-sm-6">
					<label class="form-label" for="ongkir">Ongkos kirim tetap (Rp)</label>
					<input class="form-control<?= $err('ongkir') ?>" id="ongkir" name="ongkir" type="number" min="0" value="<?= $v('ongkir') ?>">
					<?= $msg('ongkir') ?>
				</div>
				<div class="col-sm-6">
					<label class="form-label" for="gratis_ongkir">Gratis ongkir mulai (Rp)</label>
					<input class="form-control<?= $err('gratis_ongkir') ?>" id="gratis_ongkir" name="gratis_ongkir" type="number" min="0" value="<?= $v('gratis_ongkir') ?>">
					<div class="form-text">0 = tidak ada gratis ongkir.</div>
					<?= $msg('gratis_ongkir') ?>
				</div>
				<div class="col-12">
					<label class="form-label" for="kurir">Kurir yang tersedia</label>
					<input class="form-control<?= $err('kurir') ?>" id="kurir" name="kurir" value="<?= $v('kurir') ?>">
					<div class="form-text">Pisahkan dengan koma, mis. JNE, SiCepat.</div>
					<?= $msg('kurir') ?>
				</div>
			</div>
		</section>
		<section class="kotak mt-4">
			<h2 class="h5">Pembayaran</h2>
			<label class="form-label" for="rekening">Rekening tujuan</label>
			<textarea class="form-control font-monospace<?= $err('rekening') ?>" id="rekening" name="rekening" rows="3" placeholder="BNI | 0123456789 | ShopEase Miniatur"><?= $v('rekening') ?></textarea>
			<div class="form-text">Satu rekening per baris dengan format <code>Bank | Nomor | Atas nama</code>. Kosongkan untuk menutup checkout.</div>
			<?= $msg('rekening') ?>
			<label class="form-label mt-3" for="instruksi">Instruksi pembayaran</label>
			<textarea class="form-control<?= $err('instruksi') ?>" id="instruksi" name="instruksi" rows="3"><?= $v('instruksi') ?></textarea>
			<?= $msg('instruksi') ?>
		</section>
	</div>
	<div class="col-xl-6">
		<section class="kotak">
			<h2 class="h5">Kontak toko</h2>
			<div class="row g-3">
				<div class="col-sm-6">
					<label class="form-label" for="whatsapp">WhatsApp</label>
					<input class="form-control<?= $err('whatsapp') ?>" id="whatsapp" name="whatsapp" value="<?= $v('whatsapp') ?>">
				</div>
				<div class="col-sm-6">
					<label class="form-label" for="email">Email</label>
					<input class="form-control<?= $err('email') ?>" id="email" name="email" type="email" value="<?= $v('email') ?>">
					<?= $msg('email') ?>
				</div>
				<div class="col-sm-6">
					<label class="form-label" for="jam_cs">Jam layanan</label>
					<input class="form-control" id="jam_cs" name="jam_cs" value="<?= $v('jam_cs') ?>">
				</div>
				<div class="col-sm-6">
					<label class="form-label" for="alamat_toko">Lokasi gudang</label>
					<input class="form-control" id="alamat_toko" name="alamat_toko" value="<?= $v('alamat_toko') ?>">
				</div>
			</div>
		</section>
		<section class="kotak mt-4">
			<h2 class="h5">Promo di beranda</h2>
			<p class="small text-steel">Produk yang tampil adalah produk dengan harga coret. Kosongkan judul untuk menyembunyikan bagian promo.</p>
			<div class="row g-3">
				<div class="col-12">
					<label class="form-label" for="promo_judul">Judul promo</label>
					<input class="form-control<?= $err('promo_judul') ?>" id="promo_judul" name="promo_judul" value="<?= $v('promo_judul') ?>">
				</div>
				<div class="col-12">
					<label class="form-label" for="promo_ket">Keterangan</label>
					<input class="form-control" id="promo_ket" name="promo_ket" value="<?= $v('promo_ket') ?>">
				</div>
				<div class="col-sm-7">
					<label class="form-label" for="promo_selesai">Berakhir</label>
					<input class="form-control<?= $err('promo_selesai') ?>" id="promo_selesai" name="promo_selesai" type="datetime-local" value="<?= $s['promo_selesai'] && ! form_error('promo_selesai') ? date('Y-m-d\TH:i', strtotime(set_value('promo_selesai', $s['promo_selesai']))) : '' ?>">
					<?= $msg('promo_selesai') ?>
				</div>
			</div>
		</section>
		<button type="submit" class="btn btn-se mt-4">Simpan pengaturan</button>
	</div>
</div>
<?= form_close() ?>
