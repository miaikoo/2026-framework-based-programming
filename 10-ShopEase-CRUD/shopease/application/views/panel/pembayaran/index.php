<h1 class="panel-judul">Verifikasi pembayaran</h1>
<p class="text-steel">Bandingkan jumlah dan bukti transfer dengan total pesanan. Setelah diterima, pesanan masuk antrean gudang.</p>

<?php if ( ! $antrean): ?>
	<div class="kotak text-center text-steel">Tidak ada bukti transfer yang menunggu.</div>
<?php endif; ?>
<div class="row g-3">
	<?php foreach ($antrean as $b): $sesuai = (int) $b->jumlah === (int) $b->total; ?>
		<div class="col-xl-6">
			<article class="kotak h-100">
				<div class="d-flex gap-3">
					<a href="<?= site_url('panel/pesanan/bukti/'.$b->id) ?>" target="_blank" rel="noopener" class="flex-shrink-0">
						<img src="<?= site_url('panel/pesanan/bukti/'.$b->id) ?>" alt="Bukti transfer <?= $b->kode ?>" class="bukti-kecil">
					</a>
					<div class="flex-grow-1">
						<a class="fw-bold" href="<?= site_url('panel/pesanan/lihat/'.$b->pesanan_id) ?>"><?= $b->kode ?></a>
						<div class="small text-steel"><?= html_escape($b->pelanggan) ?> · diunggah <?= waktu_lalu($b->created_at) ?></div>
						<dl class="spesifikasi my-2 small">
							<dt>Transfer</dt><dd><?= rupiah($b->jumlah) ?> ke <?= html_escape($b->bank_tujuan) ?></dd>
							<dt>Pengirim</dt><dd><?= html_escape($b->nama_pengirim) ?></dd>
							<dt>Total pesanan</dt><dd><?= rupiah($b->total) ?> <?= $sesuai ? '<span class="hasil hasil-ok">sesuai</span>' : '<span class="hasil hasil-gagal">selisih '.rupiah(abs($b->total - $b->jumlah)).'</span>' ?></dd>
						</dl>
					</div>
				</div>
				<div class="d-flex flex-wrap gap-2 mt-2">
					<?= form_open('panel/pembayaran/terima/'.$b->id) ?><button type="submit" class="btn btn-se btn-se-sm">Terima</button><?= form_close() ?>
					<?= form_open('panel/pembayaran/tolak/'.$b->id, array('class' => 'd-flex gap-2 flex-grow-1')) ?>
						<label class="visually-hidden" for="alasan<?= $b->id ?>">Alasan menolak</label>
						<input class="form-control form-control-sm" id="alasan<?= $b->id ?>" name="alasan" placeholder="Alasan menolak" value="<?= $sesuai ? '' : 'Nominal transfer '.rupiah($b->jumlah).', kurang dari total pesanan.' ?>">
						<button type="submit" class="btn btn-se btn-se-line btn-se-sm">Tolak</button>
					<?= form_close() ?>
				</div>
			</article>
		</div>
	<?php endforeach; ?>
</div>
