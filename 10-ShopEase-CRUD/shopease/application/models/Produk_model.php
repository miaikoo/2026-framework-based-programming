<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CRUD produk untuk panel admin.
 * (Tampilan toko memakai Katalog_model yang hanya membaca produk yang boleh dilihat pembeli.)
 */
class Produk_model extends CI_Model
{
	private $table = 'produk';

	const PER_HALAMAN = 10;

	public function rules($id = NULL)
	{
		return array(
			array('field' => 'nama', 'label' => 'Nama produk', 'rules' => 'trim|required|min_length[3]|max_length[100]'),
			array('field' => 'slug', 'label' => 'Slug', 'rules' => array('trim', 'required', 'max_length[120]', 'regex_match[/^[a-z0-9]+(-[a-z0-9]+)*$/]',
				array('slug_unik', function ($slug) use ($id) { return ! $this->slug_dipakai($slug, $id); })),
				'errors' => array('regex_match' => 'Slug hanya huruf kecil, angka, dan tanda hubung.', 'slug_unik' => 'Slug ini sudah dipakai produk lain.')),
			array('field' => 'kategori_id', 'label' => 'Kategori', 'rules' => 'required|is_natural_no_zero'),
			array('field' => 'skala', 'label' => 'Skala', 'rules' => array('trim', 'required', 'regex_match[/^1:[0-9]{1,4}$/]'),
				'errors' => array('regex_match' => 'Skala ditulis seperti 1:87 atau 1:200.')),
			array('field' => 'bahan', 'label' => 'Bahan', 'rules' => 'trim|required|max_length[60]'),
			array('field' => 'harga', 'label' => 'Harga', 'rules' => 'trim|required|is_natural_no_zero|less_than[100000000]'),
			array('field' => 'harga_coret', 'label' => 'Harga coret', 'rules' => array('trim', 'is_natural_no_zero',
				array('coret_lebih_mahal', function ($v) { return $v === '' || $v === NULL || (int) $v > (int) $this->input->post('harga'); })),
				'errors' => array('coret_lebih_mahal' => 'Harga coret harus lebih tinggi dari harga jual.')),
			array('field' => 'stok', 'label' => 'Stok', 'rules' => 'trim|required|is_natural|less_than[100000]'),
			array('field' => 'deskripsi', 'label' => 'Deskripsi', 'rules' => 'trim|required|min_length[20]|max_length[2000]'),
		);
	}

	/**
	 * Daftar produk untuk panel dengan filter & paginasi.
	 * $f: q, kategori_id, status ('aktif' | 'nonaktif' | 'habis' | 'unggulan'), halaman
	 * @return array(rows, total)
	 */
	public function daftar(array $f)
	{
		$terapkan = function () use ($f) {
			$this->db->from($this->table.' p')->join('kategori k', 'k.id = p.kategori_id');
			if ( ! empty($f['q'])) $this->db->group_start()->like('p.nama', $f['q'])->or_like('p.slug', $f['q'])->group_end();
			if ( ! empty($f['kategori_id'])) $this->db->where('p.kategori_id', (int) $f['kategori_id']);
			switch (isset($f['status']) ? $f['status'] : '')
			{
				case 'aktif':    $this->db->where('p.aktif', 1); break;
				case 'nonaktif': $this->db->where('p.aktif', 0); break;
				case 'habis':    $this->db->where('p.stok', 0); break;
				case 'unggulan': $this->db->where('p.unggulan', 1); break;
			}
		};

		$terapkan();
		$total = $this->db->count_all_results();

		$halaman = max(1, (int) (isset($f['halaman']) ? $f['halaman'] : 1));
		$terapkan();
		$rows = $this->db->select('p.*, k.nama AS kategori, k.aktif AS kategori_aktif')
			->order_by('p.updated_at IS NULL', 'ASC', FALSE)->order_by('COALESCE(p.updated_at, p.created_at)', 'DESC', FALSE)
			->limit(self::PER_HALAMAN, ($halaman - 1) * self::PER_HALAMAN)
			->get()->result();
		return array($rows, $total);
	}

	public function cari($id)
	{
		return $this->db->get_where($this->table, array('id' => (int) $id))->row();
	}

	public function tambah(array $data)
	{
		$data['created_at'] = date('Y-m-d H:i:s');
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	public function ubah($id, array $data)
	{
		$data['updated_at'] = date('Y-m-d H:i:s');
		return $this->db->update($this->table, $data, array('id' => (int) $id));
	}

	public function sudah_dipesan($id)
	{
		return $this->db->where('produk_id', (int) $id)->count_all_results('pesanan_item') > 0;
	}

	public function hapus($id)
	{
		return $this->db->delete($this->table, array('id' => (int) $id));
	}

	public function slug_dipakai($slug, $kecuali = NULL)
	{
		$this->db->where('slug', $slug);
		if ($kecuali) $this->db->where('id !=', (int) $kecuali);
		return $this->db->count_all_results($this->table) > 0;
	}

	/** Ringkasan untuk dashboard */
	public function ringkasan($batas_stok)
	{
		return $this->db->select("COUNT(*) AS total, COALESCE(SUM(aktif = 1), 0) AS aktif, COALESCE(SUM(stok = 0), 0) AS habis,
				COALESCE(SUM(stok > 0 AND stok <= ".(int) $batas_stok."), 0) AS menipis", FALSE)
			->get($this->table)->row();
	}

	public function stok_menipis($batas, $limit = 6)
	{
		return $this->db->select('p.*, k.nama AS kategori')->from($this->table.' p')->join('kategori k', 'k.id = p.kategori_id')
			->where('p.stok <=', (int) $batas)->order_by('p.stok')->limit($limit)->get()->result();
	}
}
