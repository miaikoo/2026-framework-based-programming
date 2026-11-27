<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CRUD kategori (admin).
 *   GET       /panel/kategori               daftar
 *   GET/POST  /panel/kategori/tambah        form tambah / simpan
 *   GET/POST  /panel/kategori/ubah/{id}     form ubah / simpan
 *   POST      /panel/kategori/status/{id}   aktif <-> nonaktif
 *   POST      /panel/kategori/hapus/{id}    hapus (ditolak bila masih berisi produk)
 */
class Kategori extends Panel_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('kategori_model');
	}

	public function index()
	{
		$this->render('panel/kategori/index', array(
			'title'    => 'Kategori — Panel ShopEase',
			'kategori' => $this->kategori_model->semua(),
		));
	}

	public function tambah()
	{
		$this->_form(NULL);
	}

	public function ubah($id = NULL)
	{
		$this->_form($this->_cari($id));
	}

	public function status($id = NULL)
	{
		$this->wajib_post();
		$k = $this->_cari($id);
		$this->kategori_model->set_aktif($k->id, ! $k->aktif);
		$this->sukses($k->aktif
			? 'Kategori "'.$k->nama.'" dinonaktifkan. Semua produknya disembunyikan dari toko; status produknya tidak diubah.'
			: 'Kategori "'.$k->nama.'" diaktifkan kembali. Produk yang aktif langsung tampil lagi di toko.');
		redirect('panel/kategori');
	}

	public function hapus($id = NULL)
	{
		$this->wajib_post();
		$k = $this->_cari($id);
		$n = $this->kategori_model->jumlah_produk($k->id);
		if ($n > 0)
		{
			$this->galat('Kategori "'.$k->nama.'" masih berisi '.$n.' produk. Pindahkan produknya atau nonaktifkan kategori ini.');
		}
		else
		{
			$this->kategori_model->hapus($k->id);
			$this->sukses('Kategori "'.$k->nama.'" dihapus.');
		}
		redirect('panel/kategori');
	}

	private function _form($k)
	{
		if ($this->input->method() === 'post')
		{
			$this->form_validation->set_rules($this->kategori_model->rules($k ? $k->id : NULL));
			if ($this->form_validation->run())
			{
				$data = array(
					'nama'      => $this->input->post('nama', TRUE),
					'slug'      => $this->input->post('slug', TRUE),
					'ikon'      => $this->input->post('ikon', TRUE),
					'deskripsi' => $this->input->post('deskripsi', TRUE) ?: NULL,
					'aktif'     => $this->input->post('aktif') ? 1 : 0,
				);
				$k ? $this->kategori_model->ubah($k->id, $data) : $this->kategori_model->tambah($data);
				$this->sukses('Kategori "'.$data['nama'].'" disimpan.');
				redirect('panel/kategori');
			}
		}
		$this->render('panel/kategori/form', array(
			'title' => ($k ? 'Ubah' : 'Tambah').' kategori — Panel ShopEase',
			'k'     => $k,
		));
	}

	private function _cari($id)
	{
		$k = $this->kategori_model->cari($id);
		if ( ! $k) $this->tidak_ada();
		return $k;
	}
}
