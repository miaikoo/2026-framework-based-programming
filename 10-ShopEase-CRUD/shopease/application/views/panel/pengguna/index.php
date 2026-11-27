<?php
$kembali = $_SERVER['QUERY_STRING'] ? '?'.$_SERVER['QUERY_STRING'] : '';
$label = array('customer' => 'Pelanggan', 'operator' => 'Staf gudang', 'admin' => 'Admin');
?>
<h1 class="panel-judul">Pengguna</h1>
<p class="text-steel">Ubah peran atau hapus akun. Akun yang punya riwayat pesanan tidak bisa dihapus agar data transaksi tetap utuh.</p>

<form method="get" class="d-flex flex-wrap gap-2 align-items-center mb-3">
	<label class="visually-hidden" for="cariPengguna">Cari pengguna</label>
	<input class="form-control search-se" id="cariPengguna" name="q" value="<?= html_escape($q) ?>" placeholder="Cari nama, email, atau HP" style="max-width:300px">
	<?php if ($peran): ?><input type="hidden" name="peran" value="<?= html_escape($peran) ?>"><?php endif; ?>
	<button type="submit" class="btn btn-se btn-se-sm">Cari</button>
	<div class="filter-peran ms-lg-auto">
		<?php foreach (array('' => 'Semua') + $label as $v => $l): ?>
			<?php $n = $v === '' ? array_sum($per_peran) : $per_peran[$v]; ?>
			<a class="<?= (string) $peran === $v ? 'aktif' : '' ?>" href="<?= site_url('panel/pengguna').'?'.http_build_query(array_filter(array('peran' => $v, 'q' => $q))) ?>"><?= $l ?> <span><?= $n ?></span></a>
		<?php endforeach; ?>
	</div>
</form>

<div class="kotak p-0 overflow-hidden">
	<table class="table align-middle mb-0 tabel-pengguna">
		<thead><tr><th>Pengguna</th><th>Kontak</th><th>Login terakhir</th><th>Peran</th><th><span class="visually-hidden">Hapus</span></th></tr></thead>
		<tbody>
			<?php foreach ($daftar as $p): ?>
				<?php $saya = (int) $p->id_user === (int) $pengguna->id_user; ?>
				<tr>
					<td data-label="Pengguna"><b><?= html_escape($p->name) ?></b><?= $saya ? ' <span class="text-steel small">(kamu)</span>' : '' ?><small class="d-block text-steel"><?= html_escape($p->email) ?></small></td>
					<td data-label="Kontak" class="small"><?= $p->phone ? html_escape($p->phone) : '<span class="text-steel">—</span>' ?></td>
					<td data-label="Login terakhir" class="small"><?= waktu_lalu($p->last_login_at) ?></td>
					<td data-label="Peran">
						<?php if ($saya): ?>
							<?= badge_peran($p->role) ?>
						<?php else: ?>
							<?= form_open('panel/pengguna/peran/'.$p->id_user, array('class' => 'd-flex gap-1')) ?>
								<input type="hidden" name="kembali" value="<?= html_escape($kembali) ?>">
								<label class="visually-hidden" for="role<?= $p->id_user ?>">Peran <?= html_escape($p->name) ?></label>
								<select id="role<?= $p->id_user ?>" name="role" class="form-select form-select-sm w-auto">
									<?php foreach ($label as $r => $l): ?><option value="<?= $r ?>" <?= $p->role === $r ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?>
								</select>
								<button type="submit" class="btn btn-se btn-se-line btn-se-sm">Ubah</button>
							<?= form_close() ?>
						<?php endif; ?>
					</td>
					<td class="text-end">
						<?php if ( ! $saya): ?>
							<?= form_open('panel/pengguna/hapus/'.$p->id_user, array('onsubmit' => "return confirm('Hapus akun ".html_escape(addslashes($p->name))."?')")) ?>
								<input type="hidden" name="kembali" value="<?= html_escape($kembali) ?>">
								<button type="submit" class="btn btn-link btn-sm text-danger">Hapus</button>
							<?= form_close() ?>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
			<?php if ( ! $daftar): ?><tr><td colspan="5" class="text-steel p-4">Tidak ada pengguna yang cocok.</td></tr><?php endif; ?>
		</tbody>
	</table>
</div>
