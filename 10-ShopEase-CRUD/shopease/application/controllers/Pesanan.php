<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pesanan milik pelanggan (dijaga peta akses: 'pesanan' => customer).
 *   GET  /pesanan                      daftar
 *   GET  /pesanan/{kode}               detail + linimasa
 *   POST /pesanan/{kode}/bayar         unggah bukti transfer
 *   POST /pesanan/{kode}/batal         batalkan (selama belum dibayar)
 *   POST /pesanan/{kode}/terima        konfirmasi barang diterima
 *   GET  /pesanan/{kode}/bukti/{id}    lihat file bukti (folder storage/ tertutup untuk umum)
 */
class Pesanan extends MY_Controller
{
	const BUKTI_DIR = './storage/bukti/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model(array('pesanan_model', 'pembayaran_model', 'riwayat_model'));
		$this->load->library('alur_pesanan');
	}

	public function index()
	{
		$this->render('pesanan/index', array(
			'title'   => 'Pesanan saya — ShopEase',
			'pesanan' => $this->pesanan_model->daftar_milik($this->auth->user()->id_user),
		));
	}

	public function detail($kode = NULL)
	{
		$o = $this->_milik($kode);
		$this->render('pesanan/detail', array(
			'title'      => 'Pesanan '.$o->kode.' — ShopEase',
			'o'          => $o,
			'items'      => $this->pesanan_model->items($o->id),
			'pembayaran' => $this->pembayaran_model->milik_pesanan($o->id),
			'riwayat'    => $this->riwayat_model->milik_pesanan($o->id),
			'rekening'   => $this->pengaturan_model->rekening(),
		));
	}

	public function bayar($kode = NULL)
	{
		$this->wajib_post();
		$o = $this->_milik($kode);
		$bank = array_map(function ($r) { return $r->bank; }, $this->pengaturan_model->rekening());

		$this->form_validation->set_rules('bank_tujuan', 'Rekening tujuan', 'required|in_list['.implode(',', $bank).']');
		$this->form_validation->set_rules('nama_pengirim', 'Nama pemilik rekening', 'trim|required|min_length[3]|max_length[100]');
		$this->form_validation->set_rules('jumlah', 'Jumlah transfer', 'trim|required|is_natural_no_zero');
		if ( ! $this->form_validation->run())
		{
			$this->galat(strip_tags(validation_errors(' ', ' ')));
			redirect('pesanan/'.$o->kode);
		}

		$this->load->library('upload', array(
			'upload_path' => self::BUKTI_DIR, 'allowed_types' => 'jpg|jpeg|png|pdf', 'max_size' => 2048, 'encrypt_name' => TRUE,
		));
		if ( ! $this->upload->do_upload('bukti'))
		{
			$this->galat('Bukti transfer: '.$this->upload->display_errors('', ''));
			redirect('pesanan/'.$o->kode);
		}
		$file = $this->upload->data('file_name');

		try
		{
			$this->alur_pesanan->unggah_bukti($o, $this->auth->user(), $this->input->post('bank_tujuan'),
				$this->input->post('nama_pengirim', TRUE), (int) $this->input->post('jumlah'), $file);
			$jumlah = (int) $this->input->post('jumlah');
			$this->sukses('Bukti transfer terkirim. Admin akan memeriksanya.'.($jumlah !== (int) $o->total ? ' Catatan: jumlah yang kamu isi ('.rupiah($jumlah).') berbeda dari total pesanan.' : ''));
		}
		catch (RuntimeException $e)
		{
			@unlink(self::BUKTI_DIR.$file);
			$this->galat($e->getMessage());
		}
		redirect('pesanan/'.$o->kode);
	}

	public function batal($kode = NULL)
	{
		$this->_aksi($kode, function ($o) { $this->alur_pesanan->batal($o, $this->auth->user()); return 'Pesanan dibatalkan dan stok dikembalikan.'; });
	}

	public function terima($kode = NULL)
	{
		$this->_aksi($kode, function ($o) { $this->alur_pesanan->selesai($o, $this->auth->user()); return 'Terima kasih! Pesanan ditandai selesai.'; });
	}

	public function bukti($kode = NULL, $id = NULL)
	{
		$o = $this->_milik($kode);
		$b = $this->pembayaran_model->cari($id);
		if ( ! $b || (int) $b->pesanan_id !== (int) $o->id) $this->tidak_ada();
		kirim_file_privat(self::BUKTI_DIR, $b->bukti);
	}

	private function _aksi($kode, $fn)
	{
		$this->wajib_post();
		$o = $this->_milik($kode);
		try { $this->sukses($fn($o)); }
		catch (RuntimeException $e) { $this->galat($e->getMessage()); }
		redirect('pesanan/'.$o->kode);
	}

	/** Pesanan orang lain dijawab 404, bukan 403, agar kode pesanan tidak bisa ditebak */
	private function _milik($kode)
	{
		$o = $this->pesanan_model->milik((string) $kode, $this->auth->user()->id_user);
		if ( ! $o) $this->tidak_ada();
		return $o;
	}
}
