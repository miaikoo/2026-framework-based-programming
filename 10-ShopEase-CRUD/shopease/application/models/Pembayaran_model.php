<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran_model extends CI_Model
{
	private $table = 'pembayaran';

	public function milik_pesanan($pesanan_id)
	{
		return $this->db->select('b.*, u.name AS verifikator')->from($this->table.' b')
			->join('users u', 'u.id_user = b.diverifikasi_oleh', 'left')
			->where('b.pesanan_id', (int) $pesanan_id)->order_by('b.id', 'DESC')->get()->result();
	}

	public function cari($id)
	{
		return $this->db->get_where($this->table, array('id' => (int) $id))->row();
	}

	/** Antrean verifikasi untuk admin */
	public function menunggu()
	{
		return $this->db->select('b.*, o.kode, o.total, o.id AS pesanan_id, u.name AS pelanggan')
			->from($this->table.' b')->join('pesanan o', 'o.id = b.pesanan_id')->join('users u', 'u.id_user = o.user_id')
			->where('b.status', 'menunggu')->order_by('b.created_at')->get()->result();
	}
}
