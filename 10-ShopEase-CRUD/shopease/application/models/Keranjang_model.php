<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Keranjang pelanggan di database.
 * Kolom harga menyimpan harga saat produk dimasukkan, sehingga perubahan harga oleh
 * admin terlihat di keranjang dan pelanggan harus menyetujuinya sebelum checkout.
 */
class Keranjang_model extends CI_Model
{
	private $table = 'keranjang';
	const MAKS_QTY = 10;

	/**
	 * Isi keranjang beserta kondisi terkini tiap produk.
	 * Setiap baris punya ->masalah (NULL bila aman) yang menahan checkout.
	 */
	public function isi($user_id)
	{
		$rows = $this->db->select('c.id, c.qty, c.harga AS harga_disimpan, p.id AS produk_id, p.slug, p.nama, p.gambar, p.harga AS harga_kini,
				p.stok, p.aktif AND k.aktif AS tersedia', FALSE)
			->from($this->table.' c')
			->join('produk p', 'p.id = c.produk_id')
			->join('kategori k', 'k.id = p.kategori_id')
			->where('c.user_id', (int) $user_id)->order_by('c.id')->get()->result();

		foreach ($rows as $r)
		{
			$r->gambar = 'assets/img/produk/'.$r->gambar;
			$r->harga_berubah = (int) $r->harga_disimpan !== (int) $r->harga_kini;
			$r->subtotal = (int) $r->harga_kini * (int) $r->qty;
			if ( ! $r->tersedia)                 $r->masalah = 'Produk sudah tidak dijual. Hapus dari keranjang.';
			elseif ((int) $r->stok === 0)        $r->masalah = 'Stok habis.';
			elseif ($r->qty > $r->stok)          $r->masalah = 'Stok tinggal '.$r->stok.'. Kurangi jumlahnya.';
			elseif ($r->harga_berubah)           $r->masalah = 'Harga berubah dari '.rupiah($r->harga_disimpan).'.';
			else                                 $r->masalah = NULL;
		}
		return $rows;
	}

	public function jumlah($user_id)
	{
		$r = $this->db->select_sum('qty')->where('user_id', (int) $user_id)->get($this->table)->row();
		return (int) $r->qty;
	}

	/** Tambah produk; bila sudah ada, jumlahnya ditambahkan (maks. stok & MAKS_QTY) */
	public function tambah($user_id, $produk, $qty)
	{
		$ada = $this->db->get_where($this->table, array('user_id' => (int) $user_id, 'produk_id' => (int) $produk->id))->row();
		$baru = min(self::MAKS_QTY, (int) $produk->stok, ($ada ? (int) $ada->qty : 0) + max(1, (int) $qty));
		if ($ada)
		{
			$this->db->update($this->table, array('qty' => $baru), array('id' => $ada->id));
		}
		else
		{
			$this->db->insert($this->table, array('user_id' => (int) $user_id, 'produk_id' => (int) $produk->id, 'qty' => $baru,
				'harga' => (int) $produk->harga_akhir, 'created_at' => date('Y-m-d H:i:s')));
		}
		return $baru;
	}

	public function ubah_qty($user_id, $produk_id, $qty)
	{
		$qty = (int) $qty;
		if ($qty <= 0) return $this->hapus($user_id, $produk_id);
		return $this->db->update($this->table, array('qty' => min(self::MAKS_QTY, $qty)),
			array('user_id' => (int) $user_id, 'produk_id' => (int) $produk_id));
	}

	public function hapus($user_id, $produk_id)
	{
		return $this->db->delete($this->table, array('user_id' => (int) $user_id, 'produk_id' => (int) $produk_id));
	}

	public function kosongkan($user_id)
	{
		return $this->db->delete($this->table, array('user_id' => (int) $user_id));
	}

	/** Pelanggan menyetujui harga terbaru: harga tersimpan disamakan dengan harga produk sekarang */
	public function setujui_harga($user_id)
	{
		$this->db->query('UPDATE keranjang c JOIN produk p ON p.id = c.produk_id SET c.harga = p.harga
			WHERE c.user_id = ? AND c.harga <> p.harga', array((int) $user_id));
		return $this->db->affected_rows();
	}
}
