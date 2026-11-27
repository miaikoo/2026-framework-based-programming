<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** /panel/laporan — omzet 14 hari & produk terlaris dari pesanan yang sudah dibayar (admin) */
class Laporan extends Panel_Controller
{
	public function index()
	{
		$harian = $this->pesanan_model->omzet_harian(14);
		$this->render('panel/laporan/index', array(
			'title'    => 'Laporan — Panel ShopEase',
			'harian'   => $harian,
			'puncak'   => max(1, max(array_column($harian, 'omzet'))),
			'total14'  => array_sum(array_column($harian, 'omzet')),
			'pesanan14'=> array_sum(array_column($harian, 'pesanan')),
			'terlaris' => $this->pesanan_model->produk_terlaris_dibayar(5),
			'dibayar'  => $this->pesanan_model->total_dibayar(),
			'per_status' => $this->pesanan_model->hitung_per_status(array_keys(Pesanan_model::STATUS)),
		));
	}
}
