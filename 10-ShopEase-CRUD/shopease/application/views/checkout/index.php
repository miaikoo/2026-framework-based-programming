<?php $utama = NULL; foreach ($alamat as $a) if ($a->utama) $utama = $a; ?>
<div class="container page-head pb-5">
	<div class="breadcrumb-se"><a href="<?= site_url('keranjang') ?>">Keranjang</a> / Checkout</div>
	<h1 style="font-size:clamp(2rem,3.4vw,2.8rem)">Checkout</h1>

	<?= form_open('checkout') ?>
	<div class="row g-4 mt-1">
		<div class="col-lg-7">
			<section class="kotak">
				<div class="d-flex justify-content-between align-items-baseline">
					<h2 class="h5">Kirim ke</h2>
					<a class="small" href="<?= site_url('akun/alamat?dari=checkout') ?>">Kelola buku alamat</a>
				</div>
				<?php if ( ! $alamat): ?>
					<p class="text-steel">Belum ada alamat. Tambahkan dulu di buku alamat, lalu kembali ke halaman ini.</p>
					<a class="btn btn-se btn-se-line btn-se-sm" href="<?= site_url('akun/alamat?dari=checkout') ?>">Tambah alamat</a>
				<?php endif; ?>
				<div class="pilih-alamat">
					<?php foreach ($alamat as $a): ?>
						<label class="opsi-alamat">
							<input type="radio" name="alamat_id" value="<?= $a->id ?>" <?= $a->utama ? 'checked' : '' ?>>
							<span>
								<b><?= html_escape($a->label) ?></b><?= $a->utama ? ' <span class="chip-utama">Utama</span>' : '' ?><br>
								<?= html_escape($a->penerima) ?>, <?= html_escape($a->telepon) ?><br>
								<span class="text-steel small"><?= html_escape(Alamat_model::teks($a)) ?></span>
							</span>
						</label>
					<?php endforeach; ?>
				</div>
			</section>

			<section class="kotak mt-4">
				<h2 class="h5">Kurir</h2>
				<div class="d-flex flex-wrap gap-2">
					<?php foreach ($kurir as $i => $k): ?>
						<label class="opsi-kurir"><input type="radio" name="kurir" value="<?= html_escape($k) ?>" <?= $i === 0 ? 'checked' : '' ?>> <?= html_escape($k) ?></label>
					<?php endforeach; ?>
				</div>
				<label class="form-label mt-3" for="catatan">Catatan untuk penjual <span class="text-steel">(opsional)</span></label>
				<textarea class="form-control" id="catatan" name="catatan" rows="2" maxlength="255" placeholder="mis. tolong dibungkus kado"></textarea>
			</section>
		</div>

		<div class="col-lg-5">
			<div class="ringkasan">
				<h2 class="h5">Pesananmu</h2>
				<ul class="list-unstyled mb-3">
					<?php foreach ($isi as $i): ?>
						<li class="d-flex justify-content-between gap-3 py-1"><span><?= html_escape($i->nama) ?> <span class="text-steel">× <?= $i->qty ?></span></span><span class="text-nowrap"><?= rupiah($i->subtotal) ?></span></li>
					<?php endforeach; ?>
				</ul>
				<div class="d-flex justify-content-between"><span>Subtotal</span><span><?= rupiah($subtotal) ?></span></div>
				<div class="d-flex justify-content-between"><span>Ongkos kirim</span><span><?= $ongkir ? rupiah($ongkir) : 'Gratis' ?></span></div>
				<?php if ($ongkir && $gratis > 0): ?>
					<div class="small text-steel">Tambah <?= rupiah($gratis - $subtotal) ?> lagi untuk gratis ongkir.</div>
				<?php endif; ?>
				<hr>
				<div class="d-flex justify-content-between fs-5"><b>Total</b><b><?= rupiah($subtotal + $ongkir) ?></b></div>
				<button type="submit" class="btn btn-se w-100 mt-3" <?= $alamat ? '' : 'disabled' ?>>Buat pesanan</button>
				<p class="small text-steel mt-2 mb-0">Stok langsung dipesan untukmu. Setelah pesanan dibuat, transfer ke rekening toko lalu unggah buktinya.</p>
			</div>
		</div>
	</div>
	<?= form_close() ?>
</div>
