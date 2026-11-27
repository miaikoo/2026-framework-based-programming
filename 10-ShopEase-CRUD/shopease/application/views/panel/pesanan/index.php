<?php
$admin = $pengguna->role === 'admin';
$tautan = function (array $ubah) use ($f) {
	return site_url('panel/pesanan').'?'.http_build_query(array_filter(array_merge(array('status' => $f['status'], 'q' => $f['q']), $ubah), 'strlen'));
};
?>
<h1 class="panel-judul"><?= $admin ? 'Pesanan' : 'Antrean pengiriman' ?></h1>
<?php if ( ! $admin): ?><p class="text-steel">Hanya pesanan yang sudah dibayar. Kemas pesanan berstatus Diproses, lalu masukkan nomor resi.</p><?php endif; ?>

<div class="filter-peran my-3">
	<a class="<?= $f['status'] === '' ? 'aktif' : '' ?>" href="<?= $tautan(array('status' => '', 'hal' => '')) ?>">Semua <span><?= array_sum($per_status) ?></span></a>
	<?php foreach ($per_status as $st => $n): ?>
		<a class="<?= $f['status'] === $st ? 'aktif' : '' ?>" href="<?= $tautan(array('status' => $st)) ?>"><?= Pesanan_model::STATUS[$st][0] ?> <span><?= $n ?></span></a>
	<?php endforeach; ?>
</div>
<form method="get" class="d-flex gap-2 mb-3">
	<?php if ($f['status']): ?><input type="hidden" name="status" value="<?= html_escape($f['status']) ?>"><?php endif; ?>
	<label class="visually-hidden" for="q">Cari pesanan</label>
	<input class="form-control search-se" id="q" name="q" value="<?= html_escape($f['q']) ?>" placeholder="Kode, nama pelanggan, atau resi" style="max-width:320px">
	<button type="submit" class="btn btn-se btn-se-sm">Cari</button>
</form>

<div class="kotak p-0 overflow-hidden">
	<table class="table align-middle mb-0 tabel-pengguna">
		<thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Kurir</th><th class="text-end">Total</th><th>Status</th><th></th></tr></thead>
		<tbody>
			<?php foreach ($pesanan as $o): ?>
				<tr>
					<td data-label="Pesanan"><b><?= $o->kode ?></b><small class="d-block text-steel"><?= date('d M Y, H:i', strtotime($o->created_at)) ?> · <?= (int) $o->jumlah_barang ?> barang</small></td>
					<td data-label="Pelanggan"><?= html_escape($o->pelanggan) ?><small class="d-block text-steel"><?= html_escape($o->telepon) ?></small></td>
					<td data-label="Kurir"><?= html_escape($o->kurir) ?><?= $o->resi ? '<small class="d-block nomor">'.html_escape($o->resi).'</small>' : '' ?></td>
					<td data-label="Total" class="text-end text-nowrap"><?= rupiah($o->total) ?></td>
					<td data-label="Status"><?= badge_status($o->status) ?></td>
					<td class="text-end"><a class="btn btn-se btn-se-line btn-se-sm" href="<?= site_url('panel/pesanan/lihat/'.$o->id) ?>">Buka</a></td>
				</tr>
			<?php endforeach; ?>
			<?php if ( ! $pesanan): ?><tr><td colspan="6" class="text-steel p-4">Tidak ada pesanan untuk filter ini.</td></tr><?php endif; ?>
		</tbody>
	</table>
</div>
<?php if ($jml_hal > 1): ?>
	<nav class="halaman mt-3" aria-label="Halaman">
		<?php for ($i = 1; $i <= $jml_hal; $i++): ?>
			<a href="<?= $tautan(array('hal' => $i > 1 ? (string) $i : '')) ?>" class="<?= $i === $f['halaman'] ? 'aktif' : '' ?>"><?= $i ?></a>
		<?php endfor; ?>
	</nav>
<?php endif; ?>
