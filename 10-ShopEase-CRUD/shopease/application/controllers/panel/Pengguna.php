<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Kelola pengguna (admin): cari, filter peran, ubah peran, hapus.
 * Dipindah dari /admin/pengguna (Tugas 9) ke panel.
 */
class Pengguna extends Panel_Controller
{
	public function index()
	{
		$peran = $this->input->get('peran', TRUE);
		$q = trim((string) $this->input->get('q', TRUE));
		$this->render('panel/pengguna/index', array(
			'title'     => 'Pengguna — Panel ShopEase',
			'daftar'    => $this->user_model->daftar_pengguna($peran, $q),
			'per_peran' => $this->user_model->hitung_per_peran(),
			'peran'     => $peran,
			'q'         => $q,
		));
	}

	public function peran($id = NULL)
	{
		$this->wajib_post();
		$u = $this->user_model->cari($id);
		$baru = $this->input->post('role');
		if ( ! $u || ! in_array($baru, User_model::PERAN, TRUE))
		{
			$this->galat('Data peran tidak valid.');
		}
		elseif ((int) $u->id_user === (int) $this->auth->user()->id_user)
		{
			$this->galat('Kamu tidak bisa mengubah peran akunmu sendiri.');
		}
		else
		{
			$this->user_model->ubah_peran($u->id_user, $baru);
			$this->sukses('Peran '.$u->name.' diubah menjadi '.$baru.'.');
		}
		redirect('panel/pengguna'.$this->_kembali());
	}

	public function hapus($id = NULL)
	{
		$this->wajib_post();
		$this->load->model('pesanan_model');
		$u = $this->user_model->cari($id);
		if ( ! $u)
		{
			$this->galat('Pengguna tidak ditemukan.');
		}
		elseif ((int) $u->id_user === (int) $this->auth->user()->id_user)
		{
			$this->galat('Kamu tidak bisa menghapus akunmu sendiri.');
		}
		elseif ($this->pesanan_model->ada_milik_user($u->id_user))
		{
			// FK pesanan.user_id ON DELETE RESTRICT: riwayat transaksi tidak boleh hilang
			$this->galat($u->name.' punya riwayat pesanan sehingga akunnya tidak bisa dihapus.');
		}
		else
		{
			$this->user_model->hapus($u->id_user);
			$this->sukses('Akun '.$u->name.' dihapus.');
		}
		redirect('panel/pengguna'.$this->_kembali());
	}

	private function _kembali()
	{
		$q = (string) $this->input->post('kembali');
		return $q !== '' && $q[0] === '?' ? $q : '';
	}
}
