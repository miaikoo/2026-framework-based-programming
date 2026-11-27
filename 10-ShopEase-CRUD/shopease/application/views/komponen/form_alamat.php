<?php
/**
 * Isian alamat (tanpa tag <form>), dipakai di buku alamat dan halaman ubah alamat.
 * Variabel: $a (alamat yang diubah, atau NULL)
 */
$v = function ($f) use ($a) { return set_value($f, $a ? $a->$f : ''); };
$err = function ($f) { return form_error($f) ? ' is-invalid' : ''; };
$msg = function ($f) { return form_error($f, '<div class="invalid-feedback d-block">', '</div>'); };
?>
<div class="row g-3">
	<div class="col-sm-4">
		<label class="form-label" for="label">Label</label>
		<input class="form-control<?= $err('label') ?>" id="label" name="label" value="<?= $v('label') ?>" placeholder="Rumah, Kantor, Kos" maxlength="30">
		<?= $msg('label') ?>
	</div>
	<div class="col-sm-8">
		<label class="form-label" for="penerima">Nama penerima</label>
		<input class="form-control<?= $err('penerima') ?>" id="penerima" name="penerima" value="<?= set_value('penerima', $a ? $a->penerima : $pengguna->name) ?>" autocomplete="name">
		<?= $msg('penerima') ?>
	</div>
	<div class="col-sm-6">
		<label class="form-label" for="telepon">Nomor HP penerima</label>
		<input class="form-control<?= $err('telepon') ?>" id="telepon" name="telepon" value="<?= set_value('telepon', $a ? $a->telepon : (string) $pengguna->phone) ?>" inputmode="tel" placeholder="08xxxxxxxxxx">
		<?= $msg('telepon') ?>
	</div>
	<div class="col-12">
		<label class="form-label" for="alamat">Alamat lengkap</label>
		<textarea class="form-control<?= $err('alamat') ?>" id="alamat" name="alamat" rows="2" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan" autocomplete="street-address"><?= $v('alamat') ?></textarea>
		<?= $msg('alamat') ?>
	</div>
	<div class="col-sm-8">
		<label class="form-label" for="kota">Kota/kabupaten</label>
		<input class="form-control<?= $err('kota') ?>" id="kota" name="kota" value="<?= $v('kota') ?>" autocomplete="address-level2">
		<?= $msg('kota') ?>
	</div>
	<div class="col-sm-4">
		<label class="form-label" for="kode_pos">Kode pos</label>
		<input class="form-control<?= $err('kode_pos') ?>" id="kode_pos" name="kode_pos" value="<?= $v('kode_pos') ?>" inputmode="numeric" maxlength="5" autocomplete="postal-code">
		<?= $msg('kode_pos') ?>
	</div>
</div>
