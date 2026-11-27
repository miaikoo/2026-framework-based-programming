<div class="container page-head pb-5" style="max-width:760px">
	<div class="breadcrumb-se"><a href="<?= site_url('akun/alamat') ?>">Buku alamat</a> / Ubah</div>
	<h1 style="font-size:clamp(1.8rem,3vw,2.4rem)">Ubah alamat "<?= html_escape($a->label) ?>"</h1>
	<p class="text-steel">Perubahan tidak memengaruhi pesanan yang sudah dibuat, karena pesanan menyimpan salinan alamat saat checkout.</p>
	<section class="kotak">
		<?= form_open('akun/alamat/'.$a->id.'/ubah', array('novalidate' => 'novalidate')) ?>
			<?php $this->load->view('komponen/form_alamat', array('a' => $a)); ?>
			<div class="d-flex gap-2 mt-3">
				<button type="submit" class="btn btn-se">Simpan perubahan</button>
				<a class="btn btn-se btn-se-line" href="<?= site_url('akun/alamat') ?>">Batal</a>
			</div>
		<?= form_close() ?>
	</section>
</div>
