<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** /panel — ringkasan untuk staf gudang & admin (isinya menyesuaikan peran) */
class Dashboard extends Panel_Controller
{
	const BATAS_STOK = 5;

	public function index()
	{
		$this->load->model(array('produk_model', 'riwayat_model', 'user_model'));
		$peran = $this->auth->peran();
		$boleh = Pesanan_model::status_untuk($peran);

		$data = array(
			'title'     => 'Dashboard — Panel ShopEase',
			'per_status'=> $this->pesanan_model->hitung_per_status($boleh),
			'aktivitas' => $this->riwayat_model->terbaru($boleh, 8),
			'menipis'   => $this->produk_model->stok_menipis(self::BATAS_STOK),
			'batas_stok'=> self::BATAS_STOK,
		);
		if ($peran === 'admin')
		{
			$data['produk']     = $this->produk_model->ringkasan(self::BATAS_STOK);
			$data['dibayar']    = $this->pesanan_model->total_dibayar();
			$data['pelanggan']  = $this->user_model->hitung_per_peran()['customer'];
			$data['verifikasi'] = $this->pembayaran_model->menunggu();
			$data['checkout_siap'] = $this->pengaturan_model->checkout_siap();
		}
		$this->render('panel/dashboard', $data);
	}
}
