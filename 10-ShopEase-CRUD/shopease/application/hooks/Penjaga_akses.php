<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Hook penjaga akses (pengganti Filter CI4 di CodeIgniter 3).
 * Dijalankan pada titik post_controller_constructor, yaitu setelah controller
 * dibuat dan sebelum method-nya dipanggil, berdasarkan peta config/akses.php.
 */
class Penjaga_akses
{
	public function periksa()
	{
		$CI =& get_instance();
		$uri = trim(uri_string(), '/');

		// 1) halaman khusus tamu: yang sudah login dialihkan ke beranda perannya
		if (in_array($uri, $CI->config->item('khusus_tamu'), TRUE) && $CI->auth->cek())
		{
			redirect($CI->auth->beranda_peran());
		}

		$izin = self::aturan_untuk($uri, $CI->config->item('akses'));
		if ($izin === NULL)
		{
			return; // halaman publik
		}

		// 2) belum login: boleh lewat hanya bila aturannya mengizinkan tamu
		if ( ! $CI->auth->cek())
		{
			if (is_array($izin) && in_array('tamu', $izin, TRUE))
			{
				return;
			}
			$tujuan = uri_string().($CI->input->server('QUERY_STRING') ? '?'.$CI->input->server('QUERY_STRING') : '');
			$CI->session->set_userdata('tujuan_login', $tujuan);
			$CI->session->set_flashdata('info', 'Masuk dulu untuk membuka halaman itu.');
			redirect('login');
		}

		// 3) sudah login: perannya harus termasuk yang diizinkan
		if (is_array($izin) && ! in_array($CI->auth->peran(), $izin, TRUE))
		{
			$this->_tolak($CI, array_values(array_diff($izin, array('tamu'))));
		}
	}

	/**
	 * Cari aturan dengan awalan URL terpanjang yang cocok.
	 * @return string|array|null
	 */
	public static function aturan_untuk($uri, array $aturan)
	{
		$terpilih = NULL;
		$panjang = -1;
		foreach ($aturan as $awalan => $izin)
		{
			$cocok = ($uri === $awalan || strpos($uri.'/', $awalan.'/') === 0);
			if ($cocok && strlen($awalan) > $panjang)
			{
				$terpilih = $izin;
				$panjang = strlen($awalan);
			}
		}
		return $terpilih;
	}

	/** Tampilkan halaman 403 lalu hentikan request */
	private function _tolak($CI, array $izin)
	{
		$CI->output->set_status_header(403);
		$data = array(
			'title'   => 'Akses ditolak — ShopEase',
			'izin'    => $izin,
			'halaman' => uri_string(),
		);
		$data['content'] = $CI->load->view('halaman/ditolak', $data, TRUE);
		$CI->load->view('layouts/main', $data);
		$CI->output->_display();
		exit;
	}
}
