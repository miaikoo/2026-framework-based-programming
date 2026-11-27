<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Keranjang belanja (tamu & pelanggan; staf ditolak oleh peta akses).
 *   GET  /keranjang            isi keranjang
 *   POST /keranjang/tambah     tambah produk
 *   POST /keranjang/ubah       ubah jumlah
 *   POST /keranjang/hapus      hapus satu produk
 *   POST /keranjang/setujui    setujui harga terbaru (pelanggan)
 */
class Keranjang extends MY_Controller
{
	public function index()
	{
		$isi = $this->keranjang_toko->isi();
		$this->render('keranjang/index', array(
			'title'          => 'Keranjang — ShopEase',
			'isi'            => $isi,
			'total'          => array_sum(array_column($isi, 'subtotal')),
			'bermasalah'     => count(array_filter($isi, function ($r) { return $r->masalah !== NULL; })),
			'harga_berubah'  => count(array_filter($isi, function ($r) { return $r->harga_berubah; })),
			'checkout_siap'  => $this->pengaturan_model->checkout_siap(),
		));
	}

	public function tambah()
	{
		$this->wajib_post();
		$produk = $this->katalog_model->by_id((int) $this->input->post('produk_id'));
		if ( ! $produk)
		{
			$this->galat('Produk tidak tersedia.');
			redirect('keranjang');
		}
		if ($produk->stok < 1)
		{
			$this->galat($produk->nama.' sedang habis.');
			redirect('produk/'.$produk->slug);
		}

		$jumlah = $this->keranjang_toko->tambah($produk, (int) $this->input->post('qty'));
		$this->session->set_flashdata('notif', $produk->nama.' masuk keranjang ('.$jumlah.' pcs).');

		// kartu produk mengirim "kembali" (URI asal; string kosong = beranda), form detail produk tidak
		$kembali = $this->input->post('kembali');
		redirect($kembali !== NULL && strpos($kembali, '//') === FALSE ? $kembali : 'keranjang');
	}

	public function ubah()
	{
		$this->wajib_post();
		foreach ((array) $this->input->post('qty') as $produk_id => $qty)
		{
			$this->keranjang_toko->ubah((int) $produk_id, (int) $qty);
		}
		$this->sukses('Jumlah di keranjang diperbarui.');
		redirect('keranjang');
	}

	public function hapus()
	{
		$this->wajib_post();
		$this->keranjang_toko->hapus((int) $this->input->post('produk_id'));
		redirect('keranjang');
	}

	public function setujui()
	{
		$this->wajib_post();
		if ($this->auth->peran() === 'customer')
		{
			$n = $this->keranjang_model->setujui_harga($this->auth->user()->id_user);
			$this->sukses($n ? 'Harga terbaru untuk '.$n.' produk disetujui.' : 'Tidak ada harga yang berubah.');
		}
		redirect('keranjang');
	}
}
