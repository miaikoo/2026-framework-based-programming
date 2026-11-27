<?php
/**
 * Linimasa status pesanan, dipakai di halaman pelanggan dan panel.
 * Variabel: $riwayat, $tampil_pelaku (TRUE di panel: nama & peran pelaku ditampilkan)
 */
$tampil_pelaku = ! empty($tampil_pelaku);
$nama_peran = array('customer' => 'pelanggan', 'operator' => 'staf gudang', 'admin' => 'admin');
?>
<ol class="linimasa">
	<?php foreach ($riwayat as $r): ?>
		<li class="tahap tahap-<?= Pesanan_model::STATUS[$r->ke][1] ?>">
			<div class="d-flex flex-wrap justify-content-between gap-2">
				<b><?= $r->dari === NULL ? 'Pesanan dibuat' : Pesanan_model::STATUS[$r->ke][0] ?></b>
				<time class="small text-steel" datetime="<?= $r->created_at ?>"><?= date('d M Y, H:i', strtotime($r->created_at)) ?></time>
			</div>
			<?php if ($r->catatan): ?><div class="small"><?= html_escape($r->catatan) ?></div><?php endif; ?>
			<?php if ($tampil_pelaku): ?>
				<div class="small text-steel">
					oleh <?= $r->pelaku ? html_escape($r->pelaku).' ('.$nama_peran[$r->peran_pelaku].')' : 'sistem' ?>
					<?= $r->dari ? ' · dari '.Pesanan_model::STATUS[$r->dari][0] : '' ?>
				</div>
			<?php endif; ?>
		</li>
	<?php endforeach; ?>
</ol>
