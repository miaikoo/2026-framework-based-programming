<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_model extends CI_Model
{
	private $table = 'pesanan';
	const PER_HALAMAN = 12;

	/** status => array(label, kelas warna) */
	const STATUS = array(
		'menunggu_pembayaran' => array('Menunggu pembayaran', 'tunggu'),
		'menunggu_verifikasi' => array('Menunggu verifikasi', 'cek'),
		'diproses'            => array('Diproses', 'proses'),
		'dikirim'             => array('Dikirim', 'kirim'),
		'selesai'             => array('Selesai', 'selesai'),
		'dibatalkan'          => array('Dibatalkan', 'batal'),
	);

	/** Status yang sudah dibayar = antrean gudang */
	const SUDAH_DIBAYAR = array('diproses', 'dikirim', 'selesai');

	/** Status yang boleh dilihat tiap peran di panel */
	public static function status_untuk($peran)
	{
		return $peran === 'admin' ? array_keys(self::STATUS) : self::SUDAH_DIBAYAR;
	}

	private function _dasar()
	{
		return $this->db->select('o.*, u.name AS pelanggan, u.email,
				(SELECT SUM(qty) FROM pesanan_item WHERE pesanan_id = o.id) AS jumlah_barang', FALSE)
			->from($this->table.' o')->join('users u', 'u.id_user = o.user_id');
	}

	/** Pesanan seorang pelanggan; milik orang lain dianggap tidak ada */
	public function milik($kode, $user_id)
	{
		return $this->_dasar()->where(array('o.kode' => (string) $kode, 'o.user_id' => (int) $user_id))->get()->row();
	}

	public function daftar_milik($user_id)
	{
		return $this->_dasar()->where('o.user_id', (int) $user_id)->order_by('o.created_at', 'DESC')->get()->result();
	}

	/** Pesanan untuk panel, dibatasi status yang boleh dilihat peran */
	public function untuk_panel($id, array $boleh)
	{
		return $this->_dasar()->where('o.id', (int) $id)->where_in('o.status', $boleh)->get()->row();
	}

	/**
	 * Daftar pesanan untuk panel. $f: status, q, halaman.  @return array(rows, total)
	 */
	public function daftar_panel(array $boleh, array $f)
	{
		$terapkan = function () use ($boleh, $f) {
			$this->_dasar()->where_in('o.status', $boleh);
			if ( ! empty($f['status']) && in_array($f['status'], $boleh, TRUE)) $this->db->where('o.status', $f['status']);
			if ( ! empty($f['q'])) $this->db->group_start()->like('o.kode', $f['q'])->or_like('u.name', $f['q'])->or_like('o.resi', $f['q'])->group_end();
		};
		$terapkan();
		$total = $this->db->count_all_results();
		$halaman = max(1, (int) (isset($f['halaman']) ? $f['halaman'] : 1));
		$terapkan();
		$rows = $this->db->order_by("FIELD(o.status, 'menunggu_verifikasi', 'diproses') DESC", '', FALSE)
			->order_by('o.created_at', 'DESC')->limit(self::PER_HALAMAN, ($halaman - 1) * self::PER_HALAMAN)->get()->result();
		return array($rows, $total);
	}

	public function hitung_per_status(array $boleh)
	{
		$hasil = array_fill_keys($boleh, 0);
		$rows = $this->db->select('status, COUNT(*) AS n')->where_in('status', $boleh)->group_by('status')->get($this->table)->result();
		foreach ($rows as $r) $hasil[$r->status] = (int) $r->n;
		return $hasil;
	}

	public function items($pesanan_id)
	{
		return $this->db->select('i.*, p.slug, p.gambar')->from('pesanan_item i')->join('produk p', 'p.id = i.produk_id', 'left')
			->where('i.pesanan_id', (int) $pesanan_id)->order_by('i.id')->get()->result();
	}

	public function ada_milik_user($user_id)
	{
		return $this->db->where('user_id', (int) $user_id)->count_all_results($this->table) > 0;
	}

	/* ---------------- laporan ---------------- */

	/** Omzet & jumlah pesanan per hari dari pesanan yang sudah dibayar */
	public function omzet_harian($hari)
	{
		$sejak = date('Y-m-d', strtotime('-'.((int) $hari - 1).' days'));
		$rows = $this->db->query("SELECT DATE(r.created_at) AS tanggal, COUNT(*) AS pesanan, SUM(o.total) AS omzet
			FROM pesanan_riwayat r JOIN pesanan o ON o.id = r.pesanan_id
			WHERE r.ke = 'diproses' AND r.created_at >= ? AND o.status IN ('diproses','dikirim','selesai')
			GROUP BY DATE(r.created_at)", array($sejak))->result();
		$peta = array();
		foreach ($rows as $r) $peta[$r->tanggal] = $r;
		$hasil = array();
		for ($i = (int) $hari - 1; $i >= 0; $i--)
		{
			$t = date('Y-m-d', strtotime('-'.$i.' days'));
			$hasil[] = (object) array('tanggal' => $t, 'pesanan' => isset($peta[$t]) ? (int) $peta[$t]->pesanan : 0, 'omzet' => isset($peta[$t]) ? (int) $peta[$t]->omzet : 0);
		}
		return $hasil;
	}

	public function produk_terlaris_dibayar($limit = 5)
	{
		return $this->db->select('i.nama_produk, SUM(i.qty) AS qty, SUM(i.subtotal) AS omzet')
			->from('pesanan_item i')->join('pesanan o', 'o.id = i.pesanan_id')
			->where_in('o.status', self::SUDAH_DIBAYAR)
			->group_by('i.nama_produk')->order_by('qty', 'DESC')->limit($limit)->get()->result();
	}

	public function total_dibayar()
	{
		$r = $this->db->select('COUNT(*) AS n, COALESCE(SUM(total), 0) AS omzet', FALSE)->where_in('status', self::SUDAH_DIBAYAR)->get($this->table)->row();
		return $r;
	}
}
