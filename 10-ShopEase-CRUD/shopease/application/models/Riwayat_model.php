<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Linimasa status pesanan (ditulis oleh library Alur_pesanan) */
class Riwayat_model extends CI_Model
{
	private $table = 'pesanan_riwayat';

	public function catat($pesanan_id, $dari, $ke, $oleh, $catatan)
	{
		$this->db->insert($this->table, array(
			'pesanan_id' => (int) $pesanan_id,
			'dari'       => $dari,
			'ke'         => $ke,
			'oleh'       => $oleh ? (int) $oleh : NULL,
			'catatan'    => $catatan !== NULL && $catatan !== '' ? mb_substr($catatan, 0, 255) : NULL,
			'created_at' => date('Y-m-d H:i:s'),
		));
	}

	public function milik_pesanan($pesanan_id)
	{
		return $this->db->select('r.*, u.name AS pelaku, u.role AS peran_pelaku')->from($this->table.' r')
			->join('users u', 'u.id_user = r.oleh', 'left')
			->where('r.pesanan_id', (int) $pesanan_id)->order_by('r.created_at')->order_by('r.id')->get()->result();
	}

	public function terbaru($boleh, $limit = 6)
	{
		return $this->db->select('r.*, o.kode, u.name AS pelaku')->from($this->table.' r')
			->join('pesanan o', 'o.id = r.pesanan_id')->join('users u', 'u.id_user = r.oleh', 'left')
			->where_in('o.status', $boleh)->order_by('r.id', 'DESC')->limit($limit)->get()->result();
	}
}
