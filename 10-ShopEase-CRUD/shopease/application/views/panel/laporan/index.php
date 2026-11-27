<h1 class="panel-judul">Laporan</h1>
<p class="text-steel">Dihitung dari pesanan yang sudah dibayar (Diproses, Dikirim, Selesai), berdasarkan tanggal pembayaran diterima.</p>

<div class="angka-grid">
	<div class="angka"><b><?= rupiah($total14) ?></b><span>omzet 14 hari terakhir</span></div>
	<div class="angka"><b><?= $pesanan14 ?></b><span>pesanan dibayar (14 hari)</span></div>
	<div class="angka"><b><?= rupiah($dibayar->omzet) ?></b><span>omzet sepanjang waktu (<?= $dibayar->n ?> pesanan)</span></div>
	<div class="angka"><b><?= $per_status['dibatalkan'] ?></b><span>pesanan dibatalkan</span></div>
</div>

<div class="row g-4 mt-1">
	<div class="col-xl-7">
		<section class="kotak">
			<h2 class="h5">Omzet harian</h2>
			<div class="grafik-batang" role="img" aria-label="Grafik omzet harian 14 hari terakhir">
				<?php foreach ($harian as $h): ?>
					<div class="batang" title="<?= tanggal_id($h->tanggal) ?>: <?= rupiah($h->omzet) ?> dari <?= $h->pesanan ?> pesanan">
						<span class="nilai"><?= $h->omzet ? number_format($h->omzet / 1000, 0, ',', '.').'rb' : '' ?></span>
						<span class="isi" style="height:<?= max(2, round($h->omzet / $puncak * 100)) ?>%"></span>
						<span class="tgl"><?= date('d/m', strtotime($h->tanggal)) ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
	</div>
	<div class="col-xl-5">
		<section class="kotak">
			<h2 class="h5">Produk terlaris (dibayar)</h2>
			<table class="table table-sm align-middle mb-0">
				<thead><tr><th>Produk</th><th class="text-end">Unit</th><th class="text-end">Omzet</th></tr></thead>
				<tbody>
					<?php foreach ($terlaris as $t): ?>
						<tr><td><?= html_escape($t->nama_produk) ?></td><td class="text-end"><?= $t->qty ?></td><td class="text-end text-nowrap"><?= rupiah($t->omzet) ?></td></tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</section>
		<section class="kotak mt-3">
			<h2 class="h5">Pesanan per status</h2>
			<ul class="list-unstyled mb-0">
				<?php foreach ($per_status as $st => $n): ?>
					<li class="d-flex justify-content-between py-1"><?= badge_status($st) ?><b><?= $n ?></b></li>
				<?php endforeach; ?>
			</ul>
		</section>
	</div>
</div>
