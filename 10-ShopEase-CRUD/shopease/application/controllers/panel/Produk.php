<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CRUD produk (admin) + upload foto.
 *   GET       /panel/produk                 daftar (cari, filter kategori/status, paginasi)
 *   GET/POST  /panel/produk/tambah          form tambah / simpan
 *   GET/POST  /panel/produk/ubah/{id}       form ubah / simpan
 *   POST      /panel/produk/hapus/{id}      hapus (produk yang pernah dipesan dinonaktifkan saja)
 */
class Produk extends Panel_Controller
{
	const UPLOAD_DIR = './assets/img/produk/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model(array('produk_model', 'kategori_model'));
	}

	public function index()
	{
		$f = array(
			'q'           => trim((string) $this->input->get('q', TRUE)),
			'kategori_id' => (int) $this->input->get('kategori'),
			'status'      => (string) $this->input->get('status', TRUE),
			'halaman'     => (int) $this->input->get('hal') ?: 1,
		);
		list($rows, $total) = $this->produk_model->daftar($f);
		$this->render('panel/produk/index', array(
			'title'    => 'Produk — Panel ShopEase',
			'produk'   => $rows,
			'total'    => $total,
			'f'        => $f,
			'halaman'  => $f['halaman'],
			'jml_hal'  => max(1, (int) ceil($total / Produk_model::PER_HALAMAN)),
			'kategori' => $this->kategori_model->dropdown(),
		));
	}

	public function tambah()
	{
		$this->_form(NULL);
	}

	public function ubah($id = NULL)
	{
		$p = $this->produk_model->cari($id);
		if ( ! $p) $this->tidak_ada();
		$this->_form($p);
	}

	public function hapus($id = NULL)
	{
		$this->wajib_post();
		$p = $this->produk_model->cari($id);
		if ( ! $p) $this->tidak_ada();

		if ($this->produk_model->sudah_dipesan($p->id))
		{
			// riwayat pesanan tetap utuh (item menyimpan nama & harga), produk cukup disembunyikan
			$this->produk_model->ubah($p->id, array('aktif' => 0, 'unggulan' => 0));
			$this->sukses('"'.$p->nama.'" pernah dipesan sehingga tidak dihapus, tetapi dinonaktifkan dan disembunyikan dari toko.');
		}
		else
		{
			$this->produk_model->hapus($p->id);
			$this->_hapus_foto($p->gambar);
			$this->sukses('Produk "'.$p->nama.'" dihapus.');
		}
		redirect('panel/produk');
	}

	private function _form($p)
	{
		$upload_error = '';
		if ($this->input->method() === 'post')
		{
			$this->form_validation->set_rules($this->produk_model->rules($p ? $p->id : NULL));
			if ($this->form_validation->run())
			{
				$coret = trim((string) $this->input->post('harga_coret'));
				$data = array(
					'nama'        => $this->input->post('nama', TRUE),
					'slug'        => $this->input->post('slug', TRUE),
					'kategori_id' => (int) $this->input->post('kategori_id'),
					'skala'       => $this->input->post('skala', TRUE),
					'bahan'       => $this->input->post('bahan', TRUE),
					'harga'       => (int) $this->input->post('harga'),
					'harga_coret' => $coret !== '' ? (int) $coret : NULL,
					'stok'        => (int) $this->input->post('stok'),
					'deskripsi'   => $this->input->post('deskripsi', TRUE),
					'aktif'       => $this->input->post('aktif') ? 1 : 0,
					'unggulan'    => $this->input->post('unggulan') ? 1 : 0,
				);
				$foto = $this->_upload($data['slug']);
				if ($foto === FALSE)
				{
					$upload_error = $this->upload->display_errors('', '');
				}
				elseif ( ! $p && ! $foto)
				{
					$upload_error = 'Pilih foto produk.';
				}
				else
				{
					if ($foto)
					{
						if ($p) $this->_hapus_foto($p->gambar);
						$data['gambar'] = $foto;
					}
					$p ? $this->produk_model->ubah($p->id, $data) : $this->produk_model->tambah($data);
					$this->sukses('Produk "'.$data['nama'].'" disimpan.'.($p && (int) $p->harga !== $data['harga']
						? ' Harga berubah: pelanggan yang menyimpan produk ini di keranjang akan diminta menyetujui harga baru.' : ''));
					redirect('panel/produk');
				}
			}
		}
		$this->render('panel/produk/form', array(
			'title'        => ($p ? 'Ubah' : 'Tambah').' produk — Panel ShopEase',
			'p'            => $p,
			'kategori'     => $this->kategori_model->dropdown(),
			'upload_error' => $upload_error,
		));
	}

	/** @return string|null|false nama file, NULL bila tidak memilih file, FALSE bila gagal */
	private function _upload($slug)
	{
		if (empty($_FILES['gambar']['name'])) return NULL;
		$this->load->library('upload', array(
			'upload_path'   => self::UPLOAD_DIR,
			'allowed_types' => 'jpg|jpeg|png|webp',
			'max_size'      => 2048,
			'max_width'     => 3000,
			'max_height'    => 3000,
			'file_name'     => $slug.'-'.time(),
		));
		return $this->upload->do_upload('gambar') ? $this->upload->data('file_name') : FALSE;
	}

	private function _hapus_foto($file)
	{
		$path = self::UPLOAD_DIR.basename((string) $file);
		// foto bawaan (nama = slug.png dari data contoh) ikut dihapus juga; default.png tidak
		if ($file && $file !== 'default.png' && is_file($path)) @unlink($path);
	}
}
