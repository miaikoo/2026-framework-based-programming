<?php $peran = $pengguna->role; $menunggu = array_filter($pembayaran, function ($b) { return $b->status === 'menunggu'; }); ?>
<div class="breadcrumb-se"><a href="<?= site_url('panel/pesanan') ?>"><?= $peran === 'admin' ? 'Pesanan' : 'Antrean pengiriman' ?></a> / <?= $o->kode ?></div>
<div class="d-flex flex-wrap align-items-center gap-3">
	<h1 class="panel-judul mb-0"><?= $o->kode ?></h1><?= badge_status($o->status) ?>
</div>
<p class="text-steel">Dibuat <?= date('d M Y, H:i', strtotime($o->created_at)) ?> oleh <?= html_escape($o->pelanggan) ?> (<?= html_escape($o->email) ?>)</p>

<div class="row g-4">
	<div class="col-xl-7">
		<?php if (Alur_pesanan::boleh('kirim', $o->status, $peran)): ?>
			<section class="kotak kotak-aksi">
				<h2 class="h5">Kirim pesanan</h2>
				<p class="small text-steel">Kemas barang, kirim lewat <b><?= html_escape($o->kurir) ?></b>, lalu masukkan nomor resi.</p>
				<?= form_open('panel/pesanan/kirim/'.$o->id, array('class' => 'd-flex flex-wrap gap-2')) ?>
					<label class="visually-hidden" for="resi">Nomor resi</label>
					<input class="form-control" id="resi" name="resi" placeholder="Nomor resi <?= html_escape($o->kurir) ?>" style="max-width:280px" required>
					<button type="submit" class="btn btn-se">Tandai dikirim</button>
				<?= form_close() ?>
			</section>
		<?php elseif (Alur_pesanan::boleh('selesai', $o->status, $peran)): ?>
			<section class="kotak kotak-aksi">
				<h2 class="h5">Dalam pengiriman</h2>
				<p class="mb-2"><?= html_escape($o->kurir) ?>, resi <b class="nomor"><?= html_escape($o->resi) ?></b>. Pelanggan bisa menandai selesai sendiri; tandai di sini bila kurir sudah mengonfirmasi barang diterima.</p>
				<?= form_open('panel/pesanan/selesai/'.$o->id) ?><button type="submit" class="btn btn-se btn-se-line">Tandai selesai</button><?= form_close() ?>
			</section>
		<?php endif; ?>

		<?php if ($menunggu): $b = reset($menunggu); ?>
			<section class="kotak kotak-aksi mt-3">
				<h2 class="h5">Periksa bukti transfer</h2>
				<p class="mb-2"><?= rupiah($b->jumlah) ?> ke <?= html_escape($b->bank_tujuan) ?> a.n. <?= html_escape($b->nama_pengirim) ?>
					<?= (int) $b->jumlah === (int) $o->total ? '<span class="hasil hasil-ok">sesuai total</span>' : '<span class="hasil hasil-gagal">beda dengan total '.rupiah($o->total).'</span>' ?></p>
				<a href="<?= site_url('panel/pesanan/bukti/'.$b->id) ?>" target="_blank" rel="noopener"><img src="<?= site_url('panel/pesanan/bukti/'.$b->id) ?>" alt="Bukti transfer" class="bukti-kecil"></a>
				<div class="d-flex flex-wrap gap-2 mt-3">
					<?= form_open('panel/pembayaran/terima/'.$b->id) ?><input type="hidden" name="kembali" value="detail"><button type="submit" class="btn btn-se">Terima pembayaran</button><?= form_close() ?>
					<?= form_open('panel/pembayaran/tolak/'.$b->id, array('class' => 'd-flex gap-2')) ?>
						<input type="hidden" name="kembali" value="detail">
						<label class="visually-hidden" for="alasanTolak">Alasan penolakan</label>
						<input class="form-control form-control-sm" id="alasanTolak" name="alasan" placeholder="Alasan menolak">
						<button type="submit" class="btn btn-se btn-se-line btn-se-sm">Tolak</button>
					<?= form_close() ?>
				</div>
			</section>
		<?php endif; ?>

		<section class="kotak mt-3">
			<h2 class="h5">Isi paket</h2>
			<table class="table align-middle mb-0">
				<?php foreach ($items as $it): ?>
					<tr>
						<td><?= html_escape($it->nama_produk) ?></td>
						<td class="text-center fw-bold">× <?= $it->qty ?></td>
						<td class="text-end text-nowrap"><?= rupiah($it->subtotal) ?></td>
					</tr>
				<?php endforeach; ?>
				<tr><td colspan="2">Ongkos kirim</td><td class="text-end"><?= $o->ongkir ? rupiah($o->ongkir) : 'Gratis' ?></td></tr>
				<tr class="fw-bold"><td colspan="2">Total</td><td class="text-end"><?= rupiah($o->total) ?></td></tr>
			</table>
		</section>
		<section class="kotak mt-3">
			<h2 class="h5">Alamat pengiriman</h2>
			<p class="mb-0"><b><?= html_escape($o->penerima) ?></b>, <?= html_escape($o->telepon) ?><br><?= html_escape($o->alamat_kirim) ?></p>
			<?php if ($o->catatan): ?><p class="small mt-2 mb-0"><b>Catatan pembeli:</b> <?= html_escape($o->catatan) ?></p><?php endif; ?>
		</section>

		<?php if (Alur_pesanan::boleh('batal_admin', $o->status, $peran)): ?>
			<details class="kotak mt-3">
				<summary class="text-danger fw-semibold">Batalkan pesanan</summary>
				<?= form_open('panel/pesanan/batal/'.$o->id, array('class' => 'd-flex flex-wrap gap-2 mt-3', 'onsubmit' => "return confirm('Batalkan pesanan ini? Stok akan dikembalikan.')")) ?>
					<label class="visually-hidden" for="alasanBatal">Alasan</label>
					<input class="form-control" id="alasanBatal" name="alasan" placeholder="Alasan pembatalan (dilihat pelanggan)" style="max-width:360px">
					<button type="submit" class="btn btn-se btn-se-line">Batalkan & kembalikan stok</button>
				<?= form_close() ?>
			</details>
		<?php endif; ?>
	</div>
	<div class="col-xl-5">
		<section class="kotak">
			<h2 class="h5">Riwayat status</h2>
			<?php $this->load->view('komponen/riwayat', array('riwayat' => $riwayat, 'tampil_pelaku' => TRUE)); ?>
		</section>
		<?php if ($peran === 'admin' && $pembayaran): ?>
			<section class="kotak mt-3">
				<h2 class="h5">Konfirmasi pembayaran</h2>
				<ul class="list-unstyled mb-0">
					<?php foreach ($pembayaran as $b): ?>
						<li class="py-2 border-bottom small">
							<?= rupiah($b->jumlah) ?> · <?= html_escape($b->bank_tujuan) ?> · <?= html_escape($b->nama_pengirim) ?>
							<span class="status status-<?= array('menunggu' => 'cek', 'diterima' => 'selesai', 'ditolak' => 'batal')[$b->status] ?>"><?= ucfirst($b->status) ?></span>
							<div><a href="<?= site_url('panel/pesanan/bukti/'.$b->id) ?>" target="_blank" rel="noopener">Bukti</a><?= $b->verifikator ? ' · diperiksa '.html_escape($b->verifikator) : '' ?><?= $b->alasan ? ' · '.html_escape($b->alasan) : '' ?></div>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>
	</div>
</div>
