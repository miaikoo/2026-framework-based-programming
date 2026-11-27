<div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
	<h1 class="panel-judul mb-0">Kategori</h1>
	<a class="btn btn-se btn-se-sm" href="<?= site_url('panel/kategori/tambah') ?>">Tambah kategori</a>
</div>
<p class="text-steel mt-2">Kategori nonaktif menyembunyikan semua produknya dari toko tanpa mengubah status produk itu sendiri.</p>

<div class="kotak p-0 overflow-hidden">
	<table class="table align-middle mb-0 tabel-pengguna">
		<thead><tr><th>Kategori</th><th>Slug</th><th>Produk</th><th>Status</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
		<tbody>
			<?php foreach ($kategori as $k): ?>
				<tr class="<?= $k->aktif ? '' : 'baris-redup' ?>">
					<td data-label="Kategori"><span class="me-1" aria-hidden="true"><?= $k->ikon ?></span><b><?= html_escape($k->nama) ?></b><small class="d-block text-steel"><?= html_escape((string) $k->deskripsi) ?></small></td>
					<td data-label="Slug"><code>/kategori/<?= html_escape($k->slug) ?></code></td>
					<td data-label="Produk"><?= $k->produk_aktif ?> aktif dari <?= $k->jumlah_produk ?></td>
					<td data-label="Status"><?= $k->aktif ? '<span class="hasil hasil-ok">Aktif</span>' : '<span class="hasil hasil-gagal">Nonaktif</span>' ?></td>
					<td class="text-end">
						<div class="d-flex flex-wrap gap-1 justify-content-end">
							<a class="btn btn-se btn-se-line btn-se-sm" href="<?= site_url('panel/kategori/ubah/'.$k->id) ?>">Ubah</a>
							<?= form_open('panel/kategori/status/'.$k->id) ?>
								<button type="submit" class="btn btn-se btn-se-line btn-se-sm"><?= $k->aktif ? 'Nonaktifkan' : 'Aktifkan' ?></button>
							<?= form_close() ?>
							<?= form_open('panel/kategori/hapus/'.$k->id, array('onsubmit' => "return confirm('Hapus kategori ".html_escape(addslashes($k->nama))."?')")) ?>
								<button type="submit" class="btn btn-link btn-sm text-danger">Hapus</button>
							<?= form_close() ?>
						</div>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
