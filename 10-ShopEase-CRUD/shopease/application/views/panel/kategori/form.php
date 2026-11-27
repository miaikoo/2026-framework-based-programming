<?php
$v = function ($f, $d = '') use ($k) { return set_value($f, $k ? (string) $k->$f : $d); };
$err = function ($f) { return form_error($f) ? ' is-invalid' : ''; };
$msg = function ($f) { return form_error($f, '<div class="invalid-feedback d-block">', '</div>'); };
?>
<div class="breadcrumb-se"><a href="<?= site_url('panel/kategori') ?>">Kategori</a> / <?= $k ? 'Ubah' : 'Tambah' ?></div>
<h1 class="panel-judul"><?= $k ? 'Ubah kategori' : 'Tambah kategori' ?></h1>

<section class="kotak" style="max-width:720px">
	<?= form_open($k ? 'panel/kategori/ubah/'.$k->id : 'panel/kategori/tambah', array('novalidate' => 'novalidate')) ?>
		<div class="row g-3">
			<div class="col-sm-8">
				<label class="form-label" for="nama">Nama kategori</label>
				<input class="form-control<?= $err('nama') ?>" id="nama" name="nama" value="<?= $v('nama') ?>" autofocus>
				<?= $msg('nama') ?>
			</div>
			<div class="col-sm-4">
				<label class="form-label" for="ikon">Ikon (emoji)</label>
				<input class="form-control<?= $err('ikon') ?>" id="ikon" name="ikon" value="<?= $v('ikon', '📦') ?>" maxlength="16">
				<?= $msg('ikon') ?>
			</div>
			<div class="col-12">
				<label class="form-label" for="slug">Slug URL</label>
				<div class="input-group">
					<span class="input-group-text">/kategori/</span>
					<input class="form-control<?= $err('slug') ?>" id="slug" name="slug" value="<?= $v('slug') ?>" data-slug-dari="nama">
				</div>
				<?= $msg('slug') ?>
			</div>
			<div class="col-12">
				<label class="form-label" for="deskripsi">Deskripsi singkat</label>
				<input class="form-control<?= $err('deskripsi') ?>" id="deskripsi" name="deskripsi" value="<?= $v('deskripsi') ?>" maxlength="160">
				<?= $msg('deskripsi') ?>
			</div>
			<div class="col-12">
				<div class="form-check form-switch">
					<input class="form-check-input" type="checkbox" role="switch" id="aktif" name="aktif" value="1" <?= set_checkbox('aktif', '1', $k ? (bool) $k->aktif : TRUE) ?>>
					<label class="form-check-label" for="aktif">Aktif (kategori dan produknya tampil di toko)</label>
				</div>
			</div>
		</div>
		<div class="d-flex gap-2 mt-4">
			<button type="submit" class="btn btn-se">Simpan</button>
			<a class="btn btn-se btn-se-line" href="<?= site_url('panel/kategori') ?>">Batal</a>
		</div>
	<?= form_close() ?>
</section>
