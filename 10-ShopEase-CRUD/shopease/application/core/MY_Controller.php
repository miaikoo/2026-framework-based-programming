<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller dasar ShopEase.
 * Menyiapkan data yang tampil di setiap halaman (menu kategori, jumlah isi keranjang,
 * info toko dari pengaturan) dan render() untuk membungkus view ke layout.
 */
class MY_Controller extends CI_Controller
{
	/** layout yang dipakai render(): 'main' (toko) atau 'panel' */
	protected $layout = 'main';

	public function __construct()
	{
		parent::__construct();
		$this->load->model(array('katalog_model', 'pengaturan_model'));
		$this->load->vars(array(
			'menu_kategori'    => $this->katalog_model->kategori(),
			'jumlah_keranjang' => $this->keranjang_toko->jumlah(),
			'layanan'          => $this->katalog_model->layanan(),
			'toko'             => $this->pengaturan_model->semua(),
			'pengguna'         => $this->auth->user(),   // NULL bila tamu
		));
	}

	/**
	 * @param string $view  view isi halaman
	 * @param array  $data  data untuk view; 'title' dipakai di <title>
	 */
	protected function render($view, array $data = array())
	{
		$data['content'] = $this->load->view($view, $data, TRUE);
		$this->load->view('layouts/'.$this->layout, $data);
	}

	/**
	 * Tampilkan halaman 404 ShopEase lalu hentikan proses.
	 * show_404() bawaan tidak melewati $route['404_override'], jadi dipakai method ini
	 * agar data yang tidak ada (atau bukan milik pengguna) memakai tampilan yang sama.
	 */
	protected function tidak_ada()
	{
		$this->output->set_status_header(404);
		$this->layout = 'main';
		$this->render('halaman/tidak_ditemukan', array(
			'title' => 'Halaman tidak ditemukan — ShopEase',
			'saran' => $this->katalog_model->terlaris(3),
		));
		$this->output->_display();
		exit;
	}

	protected function wajib_post()
	{
		if ($this->input->method() !== 'post')
		{
			show_error('Metode tidak diizinkan.', 405);
		}
	}

	protected function sukses($pesan) { $this->session->set_flashdata('sukses', $pesan); }
	protected function galat($pesan)  { $this->session->set_flashdata('galat', $pesan); }
}

/**
 * Controller panel (staf gudang & admin). Hak aksesnya dijaga hook Penjaga_akses;
 * di sini hanya layout dan data yang dipakai semua halaman panel.
 */
class Panel_Controller extends MY_Controller
{
	protected $layout = 'panel';

	public function __construct()
	{
		parent::__construct();
		$this->load->model(array('pesanan_model', 'pembayaran_model'));
		$this->load->vars(array(
			'perlu_verifikasi' => $this->auth->peran() === 'admin' ? count($this->pembayaran_model->menunggu()) : 0,
			'perlu_dikirim'    => $this->db->where('status', 'diproses')->count_all_results('pesanan'),
		));
	}
}
