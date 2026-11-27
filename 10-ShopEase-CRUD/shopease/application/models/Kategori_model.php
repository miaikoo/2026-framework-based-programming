<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** CRUD kategori untuk panel admin */
class Kategori_model extends CI_Model
{
	private $table = 'kategori';

	public function rules($id = NULL)
	{
		return array(
			array('field' => 'nama', 'label' => 'Nama kategori', 'rules' => 'trim|required|min_length[3]|max_length[60]'),
			array('field' => 'slug', 'label' => 'Slug', 'rules' => array('trim', 'required', 'max_length[70]', 'regex_match[/^[a-z0-9]+(-[a-z0-9]+)*$/]',
				array('slug_unik', function ($slug) use ($id) { return ! $this->slug_dipakai($slug, $id); })),
				'errors' => array('regex_match' => 'Slug hanya huruf kecil, angka, dan tanda hubung (mis. kereta-api).', 'slug_unik' => 'Slug ini sudah dipakai kategori lain.')),
			array('field' => 'ikon', 'label' => 'Ikon', 'rules' => 'trim|required|max_length[16]'),
			array('field' => 'deskripsi', 'label' => 'Deskripsi', 'rules' => 'trim|max_length[160]'),
		);
	}

	/** Semua kategori + jumlah produk (untuk panel) */
	public function semua()
	{
		return $this->db->select('k.*, COUNT(p.id) AS jumlah_produk, COALESCE(SUM(p.aktif = 1), 0) AS produk_aktif', FALSE)
			->from($this->table.' k')
			->join('produk p', 'p.kategori_id = k.id', 'left')
			->group_by('k.id')->order_by('k.nama')->get()->result();
	}

	public function cari($id)
	{
		return $this->db->get_where($this->table, array('id' => (int) $id))->row();
	}

	public function dropdown()
	{
		$hasil = array();
		foreach ($this->db->order_by('nama')->get($this->table)->result() as $k)
		{
			$hasil[$k->id] = $k->nama.($k->aktif ? '' : ' (nonaktif)');
		}
		return $hasil;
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

	public function set_aktif($id, $aktif)
	{
		return $this->ubah($id, array('aktif' => $aktif ? 1 : 0));
	}

	public function jumlah_produk($id)
	{
		return $this->db->where('kategori_id', (int) $id)->count_all_results('produk');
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
}
