<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Verifikasi pembayaran manual (admin).
 *   GET  /panel/pembayaran              antrean bukti transfer
 *   POST /panel/pembayaran/terima/{id}  terima -> pesanan Diproses
 *   POST /panel/pembayaran/tolak/{id}   tolak dengan alasan -> pesanan kembali Menunggu pembayaran
 */
class Pembayaran extends Panel_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library('alur_pesanan');
	}

	public function index()
	{
		$this->render('panel/pembayaran/index', array(
			'title'   => 'Verifikasi pembayaran — Panel ShopEase',
			'antrean' => $this->pembayaran_model->menunggu(),
		));
	}

	public function terima($id = NULL)
	{
		$this->_proses($id, TRUE);
	}

	public function tolak($id = NULL)
	{
		$this->_proses($id, FALSE);
	}

	private function _proses($id, $terima)
	{
		$this->wajib_post();
		$b = $this->pembayaran_model->cari($id);
		if ( ! $b) $this->tidak_ada();
		$alasan = trim(strip_tags((string) $this->input->post('alasan')));
		if ( ! $terima && $alasan === '')
		{
			$this->galat('Tulis alasan penolakan agar pelanggan tahu apa yang harus diperbaiki.');
			redirect('panel/pembayaran');
		}
		try
		{
			$this->alur_pesanan->verifikasi($b, $this->auth->user(), $terima, mb_substr($alasan, 0, 200));
			$this->sukses($terima ? 'Pembayaran diterima. Pesanan masuk antrean gudang.' : 'Bukti ditolak. Pelanggan diminta mengunggah ulang.');
		}
		catch (RuntimeException $e)
		{
			$this->galat($e->getMessage());
		}
		redirect($this->input->post('kembali') === 'detail' ? 'panel/pesanan/lihat/'.$b->pesanan_id : 'panel/pembayaran');
	}
}
