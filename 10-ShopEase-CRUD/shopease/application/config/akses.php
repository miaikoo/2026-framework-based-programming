<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| Peta hak akses ShopEase
| -------------------------------------------------------------------
| Dibaca hook Penjaga_akses (application/hooks/Penjaga_akses.php) sebelum
| method controller dijalankan (pengganti Filter di CodeIgniter 4).
|
| Kunci = awalan URL. Yang dipakai adalah awalan TERPANJANG yang cocok, jadi
|         'panel/produk' mengalahkan 'panel' untuk URL /panel/produk/ubah/3.
| Nilai = 'login'                       -> semua peran yang sudah login
|         array('admin', 'operator')    -> hanya peran tersebut
|         'tamu' di dalam array         -> pengunjung yang belum login juga boleh
|
| URL yang tidak cocok dengan kunci mana pun bersifat publik.
| Peran 'operator' dipakai sebagai STAF GUDANG.
*/
$config['akses'] = array(
	// akun & belanja
	'akun'             => 'login',
	'akun/alamat'      => array('customer'),
	'keranjang'        => array('tamu', 'customer'),
	'checkout'         => array('customer'),
	'pesanan'          => array('customer'),

	// panel: staf gudang & admin
	'panel'            => array('operator', 'admin'),
	'panel/pesanan'    => array('operator', 'admin'),   // gudang hanya melihat pesanan yang sudah dibayar (diatur di controller)

	// panel: khusus admin
	'panel/pembayaran'    => array('admin'),
	'panel/kategori'      => array('admin'),
	'panel/produk'        => array('admin'),
	'panel/pengguna'      => array('admin'),
	'panel/riwayat-masuk' => array('admin'),
	'panel/laporan'       => array('admin'),
	'panel/pengaturan'    => array('admin'),
);

/*
| Halaman khusus tamu. Pengguna yang sudah login diarahkan ke beranda perannya.
*/
$config['khusus_tamu'] = array('login', 'register');

/*
| Halaman awal setiap peran setelah login.
*/
$config['beranda_peran'] = array(
	'admin'    => 'panel',
	'operator' => 'panel',
	'customer' => 'akun',
);

/*
| Pembatasan percobaan login: BATAS kali gagal dalam JENDELA menit untuk
| email + IP yang sama akan mengunci login selama KUNCI menit.
*/
$config['login_batas_gagal']   = 5;
$config['login_jendela_menit'] = 15;
$config['login_kunci_menit']   = 5;

/*
| Umur cookie "Ingat saya" (hari).
*/
$config['ingat_saya_hari'] = 30;
