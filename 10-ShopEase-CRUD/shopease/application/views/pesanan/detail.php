<?php
$peran = $pengguna->role;
$ditolak = $pembayaran && $pembayaran[0]->status === 'ditolak' && $o->status === 'menunggu_pembayaran' ? $pembayaran[0] : NULL;
?>
<div class="container page-head pb-5">
	<div class="breadcrumb-se"><a href="<?= site_url('pesanan') ?>">Pesanan saya</a> / <?= $o->kode ?></div>
	<div class="d-flex flex-wrap align-items-center gap-3">
		<h1 class="mb-0" style="font-size:clamp(1.8rem,3vw,2.4rem)">Pesanan <?= $o->kode ?></h1>
		<?= badge_status($o->status) ?>
	</div>
	<p class="text-steel">Dibuat <?= date('d M Y, H:i', strtotime($o->created_at)) ?></p>

	<div class="row g-4">
		<div class="col-lg-7">
			<?php if ($o->status === 'menunggu_pembayaran'): ?>
				<section class="kotak kotak-aksi">
					<h2 class="h5">Bayar <?= rupiah($o->total) ?></h2>
					<?php if ($ditolak): ?>
						<div class="pesan pesan-galat">Bukti sebelumnya ditolak: <?= html_escape($ditolak->alasan) ?> Unggah bukti yang benar.</div>
					<?php endif; ?>
					<p class="mb-2">Transfer tepat sesuai total ke salah satu rekening:</p>
					<ul class="rekening">
						<?php foreach ($rekening as $r): ?>
							<li><b><?= html_escape($r->bank) ?></b> <span class="nomor"><?= html_escape($r->nomor) ?></span> a.n. <?= html_escape($r->nama) ?></li>
						<?php endforeach; ?>
					</ul>
					<?php if ($toko['instruksi']): ?><p class="small text-steel"><?= html_escape($toko['instruksi']) ?></p><?php endif; ?>

					<?= form_open_multipart('pesanan/'.$o->kode.'/bayar', array('class' => 'mt-3')) ?>
						<div class="row g-3">
							<div class="col-sm-5">
								<label class="form-label" for="bank_tujuan">Ditransfer ke</label>
								<select class="form-select" id="bank_tujuan" name="bank_tujuan">
									<?php foreach ($rekening as $r): ?><option value="<?= html_escape($r->bank) ?>"><?= html_escape($r->bank) ?></option><?php endforeach; ?>
								</select>
							</div>
							<div class="col-sm-7">
								<label class="form-label" for="nama_pengirim">Nama pemilik rekening pengirim</label>
								<input class="form-control" id="nama_pengirim" name="nama_pengirim" value="<?= html_escape($pengguna->name) ?>">
							</div>
							<div class="col-sm-5">
								<label class="form-label" for="jumlah">Jumlah ditransfer</label>
								<input class="form-control" id="jumlah" name="jumlah" type="number" min="1" value="<?= (int) $o->total ?>">
							</div>
							<div class="col-sm-7">
								<label class="form-label" for="bukti">Bukti transfer <span class="text-steel">(JPG/PNG/PDF, maks. 2 MB)</span></label>
								<input class="form-control" id="bukti" name="bukti" type="file" accept=".jpg,.jpeg,.png,.pdf">
							</div>
						</div>
						<button type="submit" class="btn btn-se mt-3">Kirim bukti transfer</button>
					<?= form_close() ?>
					<?php if (Alur_pesanan::boleh('batal_pelanggan', $o->status, $peran)): ?>
						<?= form_open('pesanan/'.$o->kode.'/batal', array('class' => 'mt-3', 'onsubmit' => "return confirm('Batalkan pesanan ini? Stok akan dikembalikan.')")) ?>
							<button type="submit" class="btn btn-link p-0 text-danger">Batalkan pesanan</button>
						<?= form_close() ?>
					<?php endif; ?>
				</section>
			<?php elseif ($o->status === 'menunggu_verifikasi'): ?>
				<div class="pesan pesan-info">Bukti transfer sudah dikirim dan sedang diperiksa admin.</div>
			<?php elseif ($o->status === 'dikirim'): ?>
				<section class="kotak kotak-aksi">
					<h2 class="h5">Sedang dikirim</h2>
					<p class="mb-2"><?= html_escape($o->kurir) ?>, nomor resi <b class="nomor"><?= html_escape($o->resi) ?></b></p>
					<?= form_open('pesanan/'.$o->kode.'/terima') ?>
						<button type="submit" class="btn btn-se">Pesanan sudah saya terima</button>
					<?= form_close() ?>
				</section>
			<?php endif; ?>

			<section class="kotak mt-4">
				<h2 class="h5">Barang</h2>
				<table class="table align-middle mb-0">
					<?php foreach ($items as $it): ?>
						<tr>
							<td><?= html_escape($it->nama_produk) ?> <span class="text-steel">× <?= $it->qty ?></span><div class="small text-steel"><?= rupiah($it->harga) ?> / pcs</div></td>
							<td class="text-end text-nowrap"><?= rupiah($it->subtotal) ?></td>
						</tr>
					<?php endforeach; ?>
					<tr><td>Ongkos kirim (<?= html_escape($o->kurir) ?>)</td><td class="text-end"><?= $o->ongkir ? rupiah($o->ongkir) : 'Gratis' ?></td></tr>
					<tr class="fw-bold"><td>Total</td><td class="text-end"><?= rupiah($o->total) ?></td></tr>
				</table>
			</section>

			<section class="kotak mt-4">
				<h2 class="h5">Dikirim ke</h2>
				<p class="mb-0"><b><?= html_escape($o->penerima) ?></b>, <?= html_escape($o->telepon) ?><br><?= html_escape($o->alamat_kirim) ?></p>
				<?php if ($o->catatan): ?><p class="small text-steel mt-2 mb-0">Catatan: <?= html_escape($o->catatan) ?></p><?php endif; ?>
			</section>
		</div>

		<div class="col-lg-5">
			<section class="kotak">
				<h2 class="h5">Riwayat status</h2>
				<?php $this->load->view('komponen/riwayat', array('riwayat' => $riwayat)); ?>
			</section>
			<?php if ($pembayaran): ?>
				<section class="kotak mt-4">
					<h2 class="h5">Konfirmasi pembayaran</h2>
					<ul class="list-unstyled mb-0">
						<?php foreach ($pembayaran as $b): ?>
							<li class="py-2 border-bottom">
								<?= rupiah($b->jumlah) ?> ke <?= html_escape($b->bank_tujuan) ?>, a.n. <?= html_escape($b->nama_pengirim) ?>
								<span class="status status-<?= array('menunggu' => 'cek', 'diterima' => 'selesai', 'ditolak' => 'batal')[$b->status] ?>"><?= ucfirst($b->status) ?></span>
								<div class="small"><a href="<?= site_url('pesanan/'.$o->kode.'/bukti/'.$b->id) ?>" target="_blank" rel="noopener">Lihat bukti</a> · <?= date('d M, H:i', strtotime($b->created_at)) ?></div>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>
		</div>
	</div>
</div>
