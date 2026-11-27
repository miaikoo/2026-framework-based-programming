<h1 class="panel-judul">Riwayat masuk</h1>
<p class="text-steel">100 percobaan login terakhir. 24 jam terakhir: <?= $ringkasan->sukses ?> berhasil, <?= $ringkasan->gagal ?> gagal.</p>
<div class="filter-peran mb-3">
	<?php foreach (array('' => 'Semua', 'berhasil' => 'Berhasil', 'gagal' => 'Gagal') as $v => $l): ?>
		<a class="<?= (string) $hasil === $v ? 'aktif' : '' ?>" href="<?= site_url('panel/riwayat-masuk').($v ? '?hasil='.$v : '') ?>"><?= $l ?></a>
	<?php endforeach; ?>
</div>
<div class="kotak p-0 overflow-hidden">
	<table class="table table-sm align-middle mb-0 tabel-pengguna">
		<thead><tr><th>Waktu</th><th>Email</th><th>IP</th><th>Hasil</th></tr></thead>
		<tbody>
			<?php foreach ($log as $a): ?>
				<tr>
					<td data-label="Waktu" class="small text-nowrap"><?= date('d/m/Y H:i:s', strtotime($a->created_at)) ?></td>
					<td data-label="Email"><?= html_escape($a->email) ?><?= $a->name ? ' <span class="small text-steel">'.html_escape($a->name).'</span>' : ' <span class="small text-steel">(tidak terdaftar)</span>' ?></td>
					<td data-label="IP" class="small nomor"><?= html_escape($a->ip_address) ?></td>
					<td data-label="Hasil"><?= $a->berhasil ? '<span class="hasil hasil-ok">Berhasil</span>' : '<span class="hasil hasil-gagal">Gagal</span>' ?></td>
				</tr>
			<?php endforeach; ?>
			<?php if ( ! $log): ?><tr><td colspan="4" class="text-steel p-4">Belum ada catatan.</td></tr><?php endif; ?>
		</tbody>
	</table>
</div>
