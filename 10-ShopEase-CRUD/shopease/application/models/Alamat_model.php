<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Buku alamat pelanggan.
 * Aturan: setiap pelanggan yang punya alamat selalu punya tepat satu alamat utama.
 */
class Alamat_model extends CI_Model
{
	private $table = 'alamat';
	const MAKS = 5;

	public function rules()
	{
		return array(
			array('field' => 'label', 'label' => 'Label', 'rules' => 'trim|required|max_length[30]',
				'errors' => array('required' => 'Beri label alamat, misalnya Rumah atau Kantor.')),
			array('field' => 'penerima', 'label' => 'Nama penerima', 'rules' => 'trim|required|min_length[3]|max_length[100]'),
			array('field' => 'telepon', 'label' => 'Nomor HP', 'rules' => array('trim', 'required', 'regex_match[/^(\+62|62|0)8[0-9]{7,11}$/]'),
				'errors' => array('regex_match' => 'Nomor HP harus diawali 08 atau +628, 10–14 digit.')),
			array('field' => 'alamat', 'label' => 'Alamat', 'rules' => 'trim|required|min_length[10]|max_length[255]',
				'errors' => array('min_length' => 'Alamat terlalu pendek. Tulis nama jalan, nomor rumah, dan RT/RW bila ada.')),
			array('field' => 'kota', 'label' => 'Kota/kabupaten', 'rules' => 'trim|required|max_length[60]'),
			array('field' => 'kode_pos', 'label' => 'Kode pos', 'rules' => 'trim|required|exact_length[5]|numeric',
				'errors' => array('exact_length' => 'Kode pos terdiri dari 5 angka.', 'numeric' => 'Kode pos terdiri dari 5 angka.')),
		);
	}

	public function milik($user_id)
	{
		return $this->db->where('user_id', (int) $user_id)->order_by('utama', 'DESC')->order_by('id')->get($this->table)->result();
	}

	/** Alamat dicari selalu bersama pemiliknya; milik orang lain dianggap tidak ada */
	public function cari_milik($id, $user_id)
	{
		return $this->db->get_where($this->table, array('id' => (int) $id, 'user_id' => (int) $user_id))->row();
	}

	public function utama($user_id)
	{
		return $this->db->get_where($this->table, array('user_id' => (int) $user_id, 'utama' => 1))->row();
	}

	public function jumlah($user_id)
	{
		return $this->db->where('user_id', (int) $user_id)->count_all_results($this->table);
	}

	/** Alamat pertama otomatis menjadi alamat utama */
	public function tambah($user_id, array $data)
	{
		$data['user_id'] = (int) $user_id;
		$data['utama'] = $this->jumlah($user_id) === 0 ? 1 : 0;
		$data['created_at'] = date('Y-m-d H:i:s');
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	public function ubah($id, $user_id, array $data)
	{
		$data['updated_at'] = date('Y-m-d H:i:s');
		return $this->db->update($this->table, $data, array('id' => (int) $id, 'user_id' => (int) $user_id));
	}

	/** Semua alamat dimatikan lalu satu dinyalakan, dalam satu transaksi */
	public function jadikan_utama($id, $user_id)
	{
		$this->db->trans_start();
		$this->db->update($this->table, array('utama' => 0), array('user_id' => (int) $user_id));
		$this->db->update($this->table, array('utama' => 1), array('id' => (int) $id, 'user_id' => (int) $user_id));
		$this->db->trans_complete();
		return $this->db->trans_status();
	}

	/** Jika yang dihapus alamat utama, alamat tertua yang tersisa menggantikannya */
	public function hapus($alamat)
	{
		$this->db->trans_start();
		$this->db->delete($this->table, array('id' => (int) $alamat->id));
		if ($alamat->utama)
		{
			$pengganti = $this->db->where('user_id', (int) $alamat->user_id)->order_by('id')->limit(1)->get($this->table)->row();
			if ($pengganti) $this->db->update($this->table, array('utama' => 1), array('id' => $pengganti->id));
		}
		$this->db->trans_complete();
		return $this->db->trans_status();
	}

	public static function teks($a)
	{
		return $a->alamat.', '.$a->kota.' '.$a->kode_pos;
	}
}
