<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Checkout (khusus pelanggan, dijaga peta akses).
 * GET  /checkout  ringkasan + pilih alamat & kurir
 * POST /checkout  buat pesanan lewat Alur_pesanan::checkout()
 */
class Checkout extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('alamat_model');
		$this->load->library('alur_pesanan');
	}

	public function index()
	{
		$u = $this->auth->user();
		$isi = $this->keranjang_model->isi($u->id_user);

		// lapis 2: halaman checkout tidak bisa dibuka bila keranjang belum siap
		if ( ! $isi) redirect('keranjang');
		if ( ! $this->pengaturan_model->checkout_siap())
		{
			$this->galat('Checkout belum dibuka karena toko belum mengatur rekening tujuan pembayaran.');
			redirect('keranjang');
		}
		if (array_filter($isi, function ($r) { return $r->masalah !== NULL; }))
		{
			$this->galat('Perbaiki baris yang ditandai di keranjang sebelum checkout.');
			redirect('keranjang');
		}

		$alamat = $this->alamat_model->milik($u->id_user);

		if ($this->input->method() === 'post')
		{
			$a = $this->alamat_model->cari_milik((int) $this->input->post('alamat_id'), $u->id_user);
			if ( ! $a)
			{
				$this->galat($alamat ? 'Pilih alamat pengiriman.' : 'Tambahkan alamat pengiriman dulu di buku alamat.');
				redirect('checkout');
			}
			try
			{
				// lapis 3: diperiksa ulang di dalam transaksi (stok, harga, produk aktif, rekening)
				$kode = $this->alur_pesanan->checkout($u, $a, (string) $this->input->post('kurir'),
					trim(strip_tags((string) $this->input->post('catatan'))));
				$this->sukses('Pesanan '.$kode.' dibuat. Silakan transfer lalu unggah bukti pembayaran.');
				redirect('pesanan/'.$kode);
			}
			catch (RuntimeException $e)
			{
				$this->galat($e->getMessage());
				redirect(strpos($e->getMessage(), 'keranjang') !== FALSE ? 'keranjang' : 'checkout');
			}
		}

		$subtotal = array_sum(array_column($isi, 'subtotal'));
		$this->render('checkout/index', array(
			'title'    => 'Checkout — ShopEase',
			'isi'      => $isi,
			'alamat'   => $alamat,
			'kurir'    => $this->pengaturan_model->kurir(),
			'subtotal' => $subtotal,
			'ongkir'   => $this->pengaturan_model->ongkir($subtotal),
			'gratis'   => (int) $this->pengaturan_model->nilai('gratis_ongkir'),
		));
	}
}
