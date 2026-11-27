<?php
$qs = function (array $ubah) use ($f) {
	$q = array_filter(array('q' => $f['q'], 'kategori' => $f['kategori_id'] ?: '', 'status' => $f['status'], 'hal' => $f['halaman'] > 1 ? $f['halaman'] : '') , 'strlen');
	return site_url('panel/produk').'?'.http_build_query(array_filter(array_merge($q, $ubah), 'strlen'));
};
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
	<h1 class="panel-judul mb-0">Produk</h1>
	<a class="btn btn-se btn-se-sm" href="<?= site_url('panel/produk/tambah') ?>">Tambah produk</a>
</div>

<form method="get" class="d-flex flex-wrap gap-2 align-items-center my-3">
	<label class="visually-hidden" for="q">Cari produk</label>
	<input class="form-control search-se" id="q" name="q" value="<?= html_escape($f['q']) ?>" placeholder="Cari nama atau slug" style="max-width:260px">
	<label class="visually-hidden" for="fkat">Kategori</label>
	<?= form_dropdown('kategori', array('' => 'Semua kategori') + $kategori, $f['kategori_id'] ?: '', 'id="fkat" class="form-select w-auto"') ?>
	<label class="visually-hidden" for="fstatus">Status</label>
	<?= form_dropdown('status', array('' => 'Semua status', 'aktif' => 'Aktif', 'nonaktif' => 'Nonaktif', 'habis' => 'Stok habis', 'unggulan' => 'Unggulan'), $f['status'], 'id="fstatus" class="form-select w-auto"') ?>
	<button type="submit" class="btn btn-se btn-se-sm">Terapkan</button>
	<?php if ($f['q'] || $f['kategori_id'] || $f['status']): ?><a class="small" href="<?= site_url('panel/produk') ?>">Reset</a><?php endif; ?>
	<span class="ms-auto small text-steel"><?= $total ?> produk</span>
</form>

<div class="kotak p-0 overflow-hidden">
	<table class="table align-middle mb-0 tabel-pengguna">
		<thead><tr><th>Produk</th><th>Kategori</th><th class="text-end">Harga</th><th class="text-end">Stok</th><th>Status</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
		<tbody>
			<?php foreach ($produk as $p): ?>
				<tr class="<?= $p->aktif && $p->kategori_aktif ? '' : 'baris-redup' ?>">
					<td data-label="Produk">
						<div class="d-flex align-items-center gap-2">
							<img src="<?= base_url('assets/img/produk/'.$p->gambar) ?>" alt="" class="thumb-kecil">
							<span><b><?= html_escape($p->nama) ?></b><small class="d-block text-steel">Skala <?= $p->skala ?> · terjual <?= $p->terjual ?></small></span>
						</div>
					</td>
					<td data-label="Kategori"><?= html_escape($p->kategori) ?><?= $p->kategori_aktif ? '' : ' <span class="hasil hasil-gagal">nonaktif</span>' ?></td>
					<td data-label="Harga" class="text-end text-nowrap">
						<?php if ($p->harga_coret): ?><s class="small text-steel"><?= rupiah($p->harga_coret) ?></s><br><?php endif; ?>
						<?= rupiah($p->harga) ?>
					</td>
					<td data-label="Stok" class="text-end <?= $p->stok == 0 ? 'stok-kritis fw-bold' : '' ?>"><?= $p->stok ?></td>
					<td data-label="Status">
						<?= $p->aktif ? '<span class="hasil hasil-ok">Aktif</span>' : '<span class="hasil hasil-gagal">Nonaktif</span>' ?>
						<?= $p->unggulan ? '<span class="hasil hasil-unggul">Unggulan</span>' : '' ?>
					</td>
					<td class="text-end">
						<div class="d-flex gap-1 justify-content-end">
							<a class="btn btn-se btn-se-line btn-se-sm" href="<?= site_url('panel/produk/ubah/'.$p->id) ?>">Ubah</a>
							<?= form_open('panel/produk/hapus/'.$p->id, array('onsubmit' => "return confirm('Hapus produk ".html_escape(addslashes($p->nama))."?')")) ?>
								<button type="submit" class="btn btn-link btn-sm text-danger">Hapus</button>
							<?= form_close() ?>
						</div>
					</td>
				</tr>
			<?php endforeach; ?>
			<?php if ( ! $produk): ?><tr><td colspan="6" class="text-steel p-4">Tidak ada produk yang cocok dengan filter.</td></tr><?php endif; ?>
		</tbody>
	</table>
</div>

<?php if ($jml_hal > 1): ?>
	<nav class="halaman mt-3" aria-label="Halaman daftar produk">
		<?php for ($i = 1; $i <= $jml_hal; $i++): ?>
			<a href="<?= $qs(array('hal' => $i > 1 ? (string) $i : '')) ?>" class="<?= $i === $halaman ? 'aktif' : '' ?>"<?= $i === $halaman ? ' aria-current="page"' : '' ?>><?= $i ?></a>
		<?php endfor; ?>
	</nav>
<?php endif; ?>
