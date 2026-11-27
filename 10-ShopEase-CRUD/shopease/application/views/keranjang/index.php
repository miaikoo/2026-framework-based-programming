<?php $pelanggan = $pengguna && $pengguna->role === 'customer'; ?>
<div class="container page-head pb-5">
	<div class="breadcrumb-se"><a href="<?= base_url() ?>">Beranda</a> / Keranjang</div>
	<h1 style="font-size:clamp(2rem,3.4vw,2.8rem)">Keranjang</h1>

	<?php if ( ! $isi): ?>
		<div class="kosong">
			<div class="ikon" aria-hidden="true">🧺</div>
			<h2 class="h4 mt-2">Keranjang masih kosong</h2>
			<p class="text-steel">Pilih miniatur dari etalase lalu tekan "Tambah ke keranjang".</p>
			<a class="btn btn-se" href="<?= base_url() ?>#terbaru">Lihat koleksi terbaru</a>
		</div>
	<?php else: ?>
		<?php if ($harga_berubah): ?>
			<div class="pesan pesan-waspada d-flex flex-wrap align-items-center justify-content-between gap-2" role="alert">
				<span>Harga <?= $harga_berubah ?> produk berubah sejak kamu memasukkannya ke keranjang. Periksa baris yang ditandai, lalu setujui harga baru untuk melanjutkan.</span>
				<?= form_open('keranjang/setujui') ?><button type="submit" class="btn btn-se btn-se-sm">Setujui harga baru</button><?= form_close() ?>
			</div>
		<?php endif; ?>

		<div class="row g-4 mt-1">
			<div class="col-lg-8">
				<?= form_open('keranjang/ubah', array('id' => 'formJumlah')) ?><?= form_close() ?>
				<div class="kotak p-0 overflow-hidden">
					<table class="table align-middle tabel-keranjang mb-0">
						<thead><tr><th>Produk</th><th class="text-center">Jumlah</th><th class="text-end">Subtotal</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
						<tbody>
							<?php foreach ($isi as $i): ?>
								<tr class="<?= $i->masalah ? 'baris-masalah' : '' ?>">
									<td>
										<div class="d-flex align-items-center gap-3">
											<img src="<?= base_url($i->gambar) ?>" alt="">
											<div>
												<a class="fw-semibold text-decoration-none" href="<?= site_url('produk/'.$i->slug) ?>"><?= html_escape($i->nama) ?></a>
												<div class="small">
													<?php if ($i->harga_berubah): ?><s class="text-steel"><?= rupiah($i->harga_disimpan) ?></s><?php endif; ?>
													<?= rupiah($i->harga_kini) ?>
												</div>
												<?php if ($i->masalah): ?><div class="small masalah"><?= html_escape($i->masalah) ?></div><?php endif; ?>
											</div>
										</div>
									</td>
									<td class="text-center">
										<label class="visually-hidden" for="qty<?= $i->produk_id ?>">Jumlah <?= html_escape($i->nama) ?></label>
										<input form="formJumlah" id="qty<?= $i->produk_id ?>" type="number" name="qty[<?= $i->produk_id ?>]" value="<?= $i->qty ?>" min="0" max="10" class="form-control form-control-sm qty-input mx-auto">
									</td>
									<td class="text-end text-nowrap"><?= rupiah($i->subtotal) ?></td>
									<td class="text-end">
										<?= form_open('keranjang/hapus') ?>
											<input type="hidden" name="produk_id" value="<?= $i->produk_id ?>">
											<button type="submit" class="btn btn-link btn-sm text-danger">Hapus</button>
										<?= form_close() ?>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
					<div class="p-3 text-end border-top"><button type="submit" form="formJumlah" class="btn btn-se btn-se-line btn-se-sm">Perbarui jumlah</button></div>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="ringkasan">
					<h2 class="h5">Ringkasan</h2>
					<div class="d-flex justify-content-between mt-3"><span>Total belanja</span><b><?= rupiah($total) ?></b></div>
					<div class="small text-steel"><?= info_ongkir($toko) ?>. Ongkos kirim dihitung saat checkout.</div>
					<hr>
					<?php if ( ! $pelanggan): ?>
						<a class="btn btn-se w-100" href="<?= site_url('login') ?>">Masuk untuk checkout</a>
						<p class="small text-steel mt-2 mb-0">Isi keranjang ini otomatis pindah ke akunmu setelah masuk atau daftar.</p>
					<?php elseif ( ! $checkout_siap): ?>
						<button type="button" class="btn btn-se w-100" disabled>Checkout</button>
						<p class="small masalah mt-2 mb-0">Checkout sedang ditutup karena toko belum mengatur rekening pembayaran. Keranjangmu tetap tersimpan.</p>
					<?php elseif ($bermasalah): ?>
						<button type="button" class="btn btn-se w-100" disabled>Checkout</button>
						<p class="small masalah mt-2 mb-0">Perbaiki <?= $bermasalah ?> baris yang ditandai sebelum checkout.</p>
					<?php else: ?>
						<a class="btn btn-se w-100" href="<?= site_url('checkout') ?>">Checkout</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>
</div>
