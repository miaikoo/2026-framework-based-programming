<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Satu antarmuka untuk dua jenis keranjang:
 *  - tamu      : disimpan di session (produk_id => qty)
 *  - pelanggan : disimpan di tabel keranjang (Keranjang_model), lengkap dengan harga saat ditambahkan
 * Saat tamu login/daftar sebagai pelanggan, isi session digabung ke database (gabung_ke()).
 */
class Keranjang_toko
{
	const SESSION = 'keranjang_tamu';

	/** @var CI_Controller */
	protected $CI;

	public function __construct()
	{
		$this->CI =& get_instance();
		$this->CI->load->model(array('keranjang_model', 'katalog_model'));
	}

	private function _pelanggan()
	{
		return $this->CI->auth->peran() === 'customer' ? $this->CI->auth->user() : NULL;
	}

	private function _sesi()
	{
		return (array) $this->CI->session->userdata(self::SESSION);
	}

	/** Baris keranjang dengan bentuk yang sama untuk tamu dan pelanggan */
	public function isi()
	{
		if ($u = $this->_pelanggan())
		{
			return $this->CI->keranjang_model->isi($u->id_user);
		}
		$hasil = array();
		foreach ($this->_sesi() as $produk_id => $qty)
		{
			$p = $this->CI->katalog_model->by_id($produk_id);
			if ( ! $p) continue;
			$hasil[] = (object) array(
				'produk_id' => $p->id, 'slug' => $p->slug, 'nama' => $p->nama, 'gambar' => $p->gambar, 'qty' => (int) $qty,
				'harga_kini' => $p->harga_akhir, 'harga_disimpan' => $p->harga_akhir, 'harga_berubah' => FALSE, 'stok' => $p->stok,
				'subtotal' => $p->harga_akhir * $qty, 'tersedia' => TRUE,
				'masalah' => $qty > $p->stok ? 'Stok tinggal '.$p->stok.'. Kurangi jumlahnya.' : NULL,
			);
		}
		return $hasil;
	}

	public function jumlah()
	{
		if ($u = $this->_pelanggan()) return $this->CI->keranjang_model->jumlah($u->id_user);
		return array_sum($this->_sesi());
	}

	public function tambah($produk, $qty)
	{
		if ($u = $this->_pelanggan()) return $this->CI->keranjang_model->tambah($u->id_user, $produk, $qty);
		$isi = $this->_sesi();
		$baru = min(Keranjang_model::MAKS_QTY, $produk->stok, (isset($isi[$produk->id]) ? $isi[$produk->id] : 0) + max(1, (int) $qty));
		$isi[$produk->id] = $baru;
		$this->CI->session->set_userdata(self::SESSION, $isi);
		return $baru;
	}

	public function ubah($produk_id, $qty)
	{
		if ($u = $this->_pelanggan()) return $this->CI->keranjang_model->ubah_qty($u->id_user, $produk_id, $qty);
		$isi = $this->_sesi();
		if ((int) $qty <= 0) unset($isi[$produk_id]); else $isi[(int) $produk_id] = min(Keranjang_model::MAKS_QTY, (int) $qty);
		$this->CI->session->set_userdata(self::SESSION, $isi);
	}

	public function hapus($produk_id)
	{
		$this->ubah($produk_id, 0);
	}

	/** Pindahkan isi keranjang tamu ke akun pelanggan yang baru masuk */
	public function gabung_ke($user)
	{
		if ($user->role !== 'customer') return 0;
		$n = 0;
		foreach ($this->_sesi() as $produk_id => $qty)
		{
			$p = $this->CI->katalog_model->by_id($produk_id);
			if ($p && $p->stok > 0)
			{
				$this->CI->keranjang_model->tambah($user->id_user, $p, $qty);
				$n++;
			}
		}
		$this->CI->session->unset_userdata(self::SESSION);
		return $n;
	}
}
