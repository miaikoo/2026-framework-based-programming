<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** /panel/riwayat-masuk — log percobaan login (admin) */
class Riwayat_masuk extends Panel_Controller
{
	public function index()
	{
		$hasil = $this->input->get('hasil', TRUE);
		if (in_array($hasil, array('berhasil', 'gagal'), TRUE))
		{
			$this->db->where('a.berhasil', $hasil === 'berhasil' ? 1 : 0);
		}
		$this->render('panel/riwayat_masuk', array(
			'title'     => 'Riwayat masuk — Panel ShopEase',
			'log'       => $this->login_attempt_model->terbaru(100),
			'ringkasan' => $this->login_attempt_model->ringkasan_24jam(),
			'hasil'     => $hasil,
		));
	}
}
