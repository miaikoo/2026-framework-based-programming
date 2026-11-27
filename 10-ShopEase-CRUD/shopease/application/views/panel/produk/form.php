<?php
$v = function ($f, $d = '') use ($p) { return set_value($f, $p ? (string) $p->$f : $d); };
$err = function ($f) { return form_error($f) ? ' is-invalid' : ''; };
$msg = function ($f) { return form_error($f, '<div class="invalid-feedback d-block">', '</div>'); };
?>
<div class="breadcrumb-se"><a href="<?= site_url('panel/produk') ?>">Produk</a> / <?= $p ? 'Ubah' : 'Tambah' ?></div>
<h1 class="panel-judul"><?= $p ? 'Ubah "'.html_escape($p->nama).'"' : 'Tambah produk' ?></h1>

<?php if (validation_errors() || $upload_error): ?>
	<div class="pesan pesan-galat" role="alert">Produk belum disimpan. <?= $upload_error ? html_escape($upload_error) : 'Periksa kolom yang ditandai merah.' ?></div>
<?php endif; ?>

<?= form_open_multipart($p ? 'panel/produk/ubah/'.$p->id : 'panel/produk/tambah', array('novalidate' => 'novalidate')) ?>
<div class="row g-4">
	<div class="col-xl-8">
		<section class="kotak">
			<div class="row g-3">
				<div class="col-md-7">
					<label class="form-label" for="nama">Nama produk</label>
					<input class="form-control<?= $err('nama') ?>" id="nama" name="nama" value="<?= $v('nama') ?>" autofocus>
					<?= $msg('nama') ?>
				</div>
				<div class="col-md-5">
					<label class="form-label" for="kategori_id">Kategori</label>
					<?= form_dropdown('kategori_id', array('' => 'Pilih kategori') + $kategori, $v('kategori_id'), 'id="kategori_id" class="form-select'.$err('kategori_id').'"') ?>
					<?= $msg('kategori_id') ?>
				</div>
				<div class="col-12">
					<label class="form-label" for="slug">Slug URL</label>
					<div class="input-group">
						<span class="input-group-text">/produk/</span>
						<input class="form-control<?= $err('slug') ?>" id="slug" name="slug" value="<?= $v('slug') ?>" data-slug-dari="nama">
					</div>
					<?= $msg('slug') ?>
				</div>
				<div class="col-sm-4">
					<label class="form-label" for="skala">Skala</label>
					<input class="form-control<?= $err('skala') ?>" id="skala" name="skala" value="<?= $v('skala') ?>" placeholder="1:87">
					<?= $msg('skala') ?>
				</div>
				<div class="col-sm-8">
					<label class="form-label" for="bahan">Bahan</label>
					<input class="form-control<?= $err('bahan') ?>" id="bahan" name="bahan" value="<?= $v('bahan') ?>" placeholder="Diecast, resin, kayu jati…">
					<?= $msg('bahan') ?>
				</div>
				<div class="col-sm-4">
					<label class="form-label" for="harga">Harga jual (Rp)</label>
					<input class="form-control<?= $err('harga') ?>" id="harga" name="harga" type="number" min="1" value="<?= $v('harga') ?>">
					<?= $msg('harga') ?>
				</div>
				<div class="col-sm-4">
					<label class="form-label" for="harga_coret">Harga coret <span class="text-steel">(opsional)</span></label>
					<input class="form-control<?= $err('harga_coret') ?>" id="harga_coret" name="harga_coret" type="number" min="1" value="<?= $v('harga_coret') ?>">
					<?= $msg('harga_coret') ?>
				</div>
				<div class="col-sm-4">
					<label class="form-label" for="stok">Stok</label>
					<input class="form-control<?= $err('stok') ?>" id="stok" name="stok" type="number" min="0" value="<?= $v('stok', '0') ?>">
					<?= $msg('stok') ?>
				</div>
				<div class="col-12">
					<label class="form-label" for="deskripsi">Deskripsi</label>
					<textarea class="form-control<?= $err('deskripsi') ?>" id="deskripsi" name="deskripsi" rows="4"><?= $v('deskripsi') ?></textarea>
					<?= $msg('deskripsi') ?>
				</div>
			</div>
		</section>
	</div>
	<div class="col-xl-4">
		<section class="kotak">
			<label class="form-label" for="gambar">Foto produk</label>
			<img id="pratinjau" class="w-100 rounded-3 mb-2" src="<?= base_url('assets/img/produk/'.($p ? $p->gambar : 'default.png')) ?>" alt="Pratinjau foto produk">
			<input class="form-control<?= $upload_error ? ' is-invalid' : '' ?>" type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp" data-pratinjau="pratinjau">
			<div class="form-text">JPG/PNG/WEBP, maks. 2 MB.<?= $p ? ' Kosongkan bila tidak diganti.' : '' ?></div>
		</section>
		<section class="kotak mt-3">
			<div class="form-check form-switch mb-2">
				<input class="form-check-input" type="checkbox" role="switch" id="aktif" name="aktif" value="1" <?= set_checkbox('aktif', '1', $p ? (bool) $p->aktif : TRUE) ?>>
				<label class="form-check-label" for="aktif">Aktif dijual</label>
			</div>
			<div class="form-check form-switch">
				<input class="form-check-input" type="checkbox" role="switch" id="unggulan" name="unggulan" value="1" <?= set_checkbox('unggulan', '1', $p ? (bool) $p->unggulan : FALSE) ?>>
				<label class="form-check-label" for="unggulan">Unggulan (tampil di etalase beranda)</label>
			</div>
		</section>
		<div class="d-flex gap-2 mt-3">
			<button type="submit" class="btn btn-se">Simpan produk</button>
			<a class="btn btn-se btn-se-line" href="<?= site_url('panel/produk') ?>">Batal</a>
		</div>
	</div>
</div>
<?= form_close() ?>
