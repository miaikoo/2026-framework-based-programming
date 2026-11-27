<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Buku alamat pelanggan (CRUD). URL /akun/alamat/... lihat config/routes.php.
 *   GET       /akun/alamat               daftar + form tambah
 *   POST      /akun/alamat/tambah        simpan alamat baru
 *   GET/POST  /akun/alamat/{id}/ubah     form ubah / simpan perubahan
 *   POST      /akun/alamat/{id}/utama    jadikan alamat utama
 *   POST      /akun/alamat/{id}/hapus    hapus
 */
class Alamat extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('alamat_model');
	}

	public function index()
	{
		$this->render('akun/alamat', array(
			'title'  => 'Buku alamat — ShopEase',
			'alamat' => $this->alamat_model->milik($this->_uid()),
			'maks'   => Alamat_model::MAKS,
			'kembali_checkout' => $this->input->get('dari') === 'checkout',
		));
	}

	public function tambah()
	{
		$this->wajib_post();
		if ($this->alamat_model->jumlah($this->_uid()) >= Alamat_model::MAKS)
		{
			$this->galat('Buku alamat sudah berisi '.Alamat_model::MAKS.' alamat. Hapus salah satu untuk menambah yang baru.');
			redirect('akun/alamat');
		}
		$this->form_validation->set_rules($this->alamat_model->rules());
		if ( ! $this->form_validation->run())
		{
			return $this->index();
		}
		$this->alamat_model->tambah($this->_uid(), $this->_input());
		$this->sukses('Alamat "'.$this->input->post('label', TRUE).'" ditambahkan.');
		redirect($this->input->post('dari') === 'checkout' ? 'checkout' : 'akun/alamat');
	}

	public function ubah($id = NULL)
	{
		$a = $this->_milik($id);
		if ($this->input->method() === 'post')
		{
			$this->form_validation->set_rules($this->alamat_model->rules());
			if ($this->form_validation->run())
			{
				$this->alamat_model->ubah($a->id, $this->_uid(), $this->_input());
				$this->sukses('Alamat "'.$this->input->post('label', TRUE).'" diperbarui.');
				redirect('akun/alamat');
			}
		}
		$this->render('akun/alamat_ubah', array('title' => 'Ubah alamat — ShopEase', 'a' => $a));
	}

	public function utama($id = NULL)
	{
		$this->wajib_post();
		$a = $this->_milik($id);
		$this->alamat_model->jadikan_utama($a->id, $this->_uid());
		$this->sukses('"'.$a->label.'" sekarang alamat utama dan otomatis terpilih saat checkout.');
		redirect('akun/alamat');
	}

	public function hapus($id = NULL)
	{
		$this->wajib_post();
		$a = $this->_milik($id);
		$this->alamat_model->hapus($a);
		// pesanan lama tidak terpengaruh: pesanan menyimpan salinan teks alamat
		$this->sukses('Alamat "'.$a->label.'" dihapus.'.($a->utama ? ' Alamat utama dipindah ke alamat lain.' : ''));
		redirect('akun/alamat');
	}

	private function _input()
	{
		$data = array();
		foreach (array('label', 'penerima', 'telepon', 'alamat', 'kota', 'kode_pos') as $f)
		{
			$data[$f] = $this->input->post($f, TRUE);
		}
		return $data;
	}

	private function _uid()
	{
		return $this->auth->user()->id_user;
	}

	/** Alamat milik orang lain dijawab 404 agar ID tidak bisa ditebak satu per satu */
	private function _milik($id)
	{
		$a = $this->alamat_model->cari_milik((int) $id, $this->_uid());
		if ( ! $a) $this->tidak_ada();
		return $a;
	}
}
