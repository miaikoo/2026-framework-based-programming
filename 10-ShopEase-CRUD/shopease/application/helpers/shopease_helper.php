<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if ( ! function_exists('rupiah'))
{
	function rupiah($angka)
	{
		return 'Rp'.number_format((float) $angka, 0, ',', '.');
	}
}

if ( ! function_exists('tanggal_id'))
{
	function tanggal_id($datetime)
	{
		$bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
		$t = strtotime($datetime);
		return date('j', $t).' '.$bulan[(int) date('n', $t)].' '.date('Y', $t);
	}
}

if ( ! function_exists('badge_peran'))
{
	/** Label peran pengguna */
	function badge_peran($peran)
	{
		$nama = array('customer' => 'Pelanggan', 'operator' => 'Staf gudang', 'admin' => 'Admin');
		return '<span class="peran peran-'.$peran.'">'.(isset($nama[$peran]) ? $nama[$peran] : html_escape($peran)).'</span>';
	}
}

if ( ! function_exists('waktu_lalu'))
{
	/** "2026-11-21 09:00:00" -> "3 jam lalu" */
	function waktu_lalu($datetime)
	{
		if ( ! $datetime) return 'belum pernah';
		$d = time() - strtotime($datetime);
		if ($d < 60) return 'baru saja';
		if ($d < 3600) return floor($d / 60).' menit lalu';
		if ($d < 86400) return floor($d / 3600).' jam lalu';
		if ($d < 86400 * 30) return floor($d / 86400).' hari lalu';
		return tanggal_id($datetime);
	}
}

if ( ! function_exists('badge_status'))
{
	/** Label status pesanan dengan warna sesuai tahap */
	function badge_status($status)
	{
		$s = Pesanan_model::STATUS[$status];
		return '<span class="status status-'.$s[1].'">'.$s[0].'</span>';
	}
}

if ( ! function_exists('kirim_file_privat'))
{
	/** Kirim file dari folder privat (storage/) ke browser setelah hak akses diperiksa controller */
	function kirim_file_privat($folder, $nama_file)
	{
		$path = $folder.basename((string) $nama_file);
		if ( ! $nama_file || ! is_file($path))
		{
			show_404();
		}
		get_instance()->load->helper('file');
		header('Content-Type: '.get_mime_by_extension($path));
		header('Content-Length: '.filesize($path));
		header('Content-Disposition: inline; filename="'.basename($path).'"');
		header('X-Content-Type-Options: nosniff');
		header('Cache-Control: private, max-age=0');
		readfile($path);
		exit;
	}
}

if ( ! function_exists('info_ongkir'))
{
	/** Kalimat ongkir untuk ditampilkan ke pembeli, dari pengaturan toko */
	function info_ongkir(array $toko)
	{
		$ongkir = (int) $toko['ongkir'];
		$gratis = (int) $toko['gratis_ongkir'];
		if ($ongkir === 0) return 'Gratis ongkir ke seluruh Indonesia';
		return 'Ongkir '.rupiah($ongkir).($gratis > 0 ? ', gratis untuk belanja mulai '.rupiah($gratis) : '');
	}
}
