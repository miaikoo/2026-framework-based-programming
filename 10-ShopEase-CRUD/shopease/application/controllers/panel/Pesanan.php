<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pesanan di panel.
 * Admin melihat semua status. Staf gudang hanya melihat antrean yang sudah dibayar
 * (Diproses, Dikirim, Selesai); pesanan lain dijawab 404 walau dibuka langsung lewat URL.
 *   GET  /panel/pesanan               daftar (filter status, cari)
 *   GET  /panel/pesanan/lihat/{id}    detail + linimasa
 *   POST /panel/pesanan/kirim/{id}    input resi            (gudang, admin)
 *   POST /panel/pesanan/selesai/{id}  tandai selesai        (gudang, admin)
 *   POST /panel/pesanan/batal/{id}    batalkan              (admin)
 *   GET  /panel/pesanan/bukti/{id}    file bukti transfer   (admin)
 */
class Pesanan extends Panel_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('riwayat_model');
		$this->load->library('alur_pesanan');
	}

	public function index()
	{
		$boleh = Pesanan_model::status_untuk($this->auth->peran());
		$f = array(
			'status'  => (string) $this->input->get('status', TRUE),
			'q'       => trim((string) $this->input->get('q', TRUE)),
			'halaman' => (int) $this->input->get('hal') ?: 1,
		);
		list($rows, $total) = $this->pesanan_model->daftar_panel($boleh, $f);
		$this->render('panel/pesanan/index', array(
			'title'      => ($this->auth->peran() === 'admin' ? 'Pesanan' : 'Antrean pengiriman').' — Panel ShopEase',
			'pesanan'    => $rows,
			'per_status' => $this->pesanan_model->hitung_per_status($boleh),
			'f'          => $f,
			'total'      => $total,
			'jml_hal'    => max(1, (int) ceil($total / Pesanan_model::PER_HALAMAN)),
		));
	}

	public function lihat($id = NULL)
	{
		$o = $this->_cari($id);
		$this->render('panel/pesanan/lihat', array(
			'title'      => 'Pesanan '.$o->kode.' — Panel ShopEase',
			'o'          => $o,
			'items'      => $this->pesanan_model->items($o->id),
			'riwayat'    => $this->riwayat_model->milik_pesanan($o->id),
			'pembayaran' => $this->auth->peran() === 'admin' ? $this->pembayaran_model->milik_pesanan($o->id) : array(),
		));
	}

	public function kirim($id = NULL)
	{
		$this->_aksi($id, function ($o) {
			$resi = strtoupper(trim(preg_replace('/\s+/', ' ', (string) $this->input->post('resi'))));
			if ( ! preg_match('/^[A-Z0-9 \-]{6,30}$/', $resi))
			{
				throw new RuntimeException('Nomor resi 6–30 karakter, hanya huruf, angka, spasi, atau tanda hubung.');
			}
			$this->alur_pesanan->kirim($o, $this->auth->user(), $resi);
			return 'Pesanan '.$o->kode.' ditandai dikirim dengan resi '.$resi.'.';
		});
	}

	public function selesai($id = NULL)
	{
		$this->_aksi($id, function ($o) {
			$this->alur_pesanan->selesai($o, $this->auth->user());
			return 'Pesanan '.$o->kode.' ditandai selesai.';
		});
	}

	public function batal($id = NULL)
	{
		$this->_aksi($id, function ($o) {
			$alasan = trim(strip_tags((string) $this->input->post('alasan')));
			if ($alasan === '') throw new RuntimeException('Tulis alasan pembatalan agar pelanggan tahu.');
			$this->alur_pesanan->batal($o, $this->auth->user(), mb_substr($alasan, 0, 150));
			return 'Pesanan '.$o->kode.' dibatalkan, stok dikembalikan.';
		});
	}

	public function bukti($id = NULL)
	{
		if ($this->auth->peran() !== 'admin') $this->tidak_ada();
		$b = $this->pembayaran_model->cari($id);
		if ( ! $b) $this->tidak_ada();
		kirim_file_privat('./storage/bukti/', $b->bukti);
	}

	private function _aksi($id, $fn)
	{
		$this->wajib_post();
		$o = $this->_cari($id);
		try { $this->sukses($fn($o)); }
		catch (RuntimeException $e) { $this->galat($e->getMessage()); }
		redirect('panel/pesanan/lihat/'.$o->id);
	}

	/** Pesanan di luar status yang boleh dilihat peran ini dianggap tidak ada */
	private function _cari($id)
	{
		$o = $this->pesanan_model->untuk_panel($id, Pesanan_model::status_untuk($this->auth->peran()));
		if ( ! $o) $this->tidak_ada();
		return $o;
	}
}
