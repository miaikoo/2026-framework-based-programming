<div class="container page-head pb-5">
	<div class="breadcrumb-se"><a href="<?= site_url('akun') ?>">Akun</a> / Buku alamat</div>
	<h1 style="font-size:clamp(2rem,3.4vw,2.8rem)">Buku alamat</h1>
	<p class="text-steel">Alamat utama otomatis terpilih saat checkout. Maksimal <?= $maks ?> alamat.</p>
	<?php if ($kembali_checkout && $alamat): ?>
		<a class="btn btn-se btn-se-sm mb-3" href="<?= site_url('checkout') ?>">Kembali ke checkout</a>
	<?php endif; ?>

	<div class="row g-4">
		<div class="col-lg-7">
			<?php if ( ! $alamat): ?>
				<div class="kotak text-center text-steel">Belum ada alamat. Isi form di samping; alamat pertama otomatis menjadi alamat utama.</div>
			<?php endif; ?>
			<div class="daftar-alamat">
				<?php foreach ($alamat as $a): ?>
					<article class="kartu-alamat<?= $a->utama ? ' utama' : '' ?>">
						<div class="d-flex justify-content-between align-items-start gap-2">
							<div>
								<b><?= html_escape($a->label) ?></b> <?= $a->utama ? '<span class="chip-utama">Utama</span>' : '' ?>
								<div><?= html_escape($a->penerima) ?>, <?= html_escape($a->telepon) ?></div>
								<div class="text-steel small"><?= html_escape(Alamat_model::teks($a)) ?></div>
							</div>
						</div>
						<div class="d-flex flex-wrap gap-2 mt-2">
							<a class="btn btn-se btn-se-line btn-se-sm" href="<?= site_url('akun/alamat/'.$a->id.'/ubah') ?>">Ubah</a>
							<?php if ( ! $a->utama): ?>
								<?= form_open('akun/alamat/'.$a->id.'/utama') ?><button type="submit" class="btn btn-se btn-se-line btn-se-sm">Jadikan utama</button><?= form_close() ?>
							<?php endif; ?>
							<?= form_open('akun/alamat/'.$a->id.'/hapus', array('onsubmit' => "return confirm('Hapus alamat ".html_escape(addslashes($a->label))."?')")) ?>
								<button type="submit" class="btn btn-link btn-sm text-danger">Hapus</button>
							<?= form_close() ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="col-lg-5">
			<section class="kotak">
				<h2 class="h5">Tambah alamat</h2>
				<?php if (count($alamat) >= $maks): ?>
					<p class="text-steel mb-0">Buku alamat sudah penuh. Hapus salah satu alamat untuk menambah yang baru.</p>
				<?php else: ?>
					<?= form_open('akun/alamat/tambah', array('novalidate' => 'novalidate')) ?>
						<?php if ($kembali_checkout): ?><input type="hidden" name="dari" value="checkout"><?php endif; ?>
						<?php $this->load->view('komponen/form_alamat', array('a' => NULL)); ?>
						<button type="submit" class="btn btn-se mt-3">Simpan alamat</button>
					<?= form_close() ?>
				<?php endif; ?>
			</section>
		</div>
	</div>
</div>
