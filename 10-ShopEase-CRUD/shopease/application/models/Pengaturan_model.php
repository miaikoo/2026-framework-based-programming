<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pengaturan toko (tabel kunci-nilai).
 * Dibaca sekali per request lalu disimpan di properti, sehingga dipanggil dari
 * footer, keranjang, checkout, dan halaman kontak tetap hanya satu query.
 */
class Pengaturan_model extends CI_Model
{
	private $table = 'pengaturan';

	/** Kunci yang dikenal beserta nilai bawaannya bila belum pernah disimpan */
	const BAWAAN = array(
		'ongkir'        => '0',
		'gratis_ongkir' => '0',      // 0 = tidak ada gratis ongkir
		'rekening'      => '',       // satu rekening per baris: Bank | Nomor | Atas nama
		'instruksi'     => '',
		'kurir'         => 'JNE',    // dipisah koma
		'whatsapp'      => '',
		'email'         => '',
		'jam_cs'        => '',
		'alamat_toko'   => '',
		'promo_judul'   => '',
		'promo_ket'     => '',
		'promo_selesai' => '',
	);

	private $cache = NULL;

	public function semua()
	{
		if ($this->cache === NULL)
		{
			$tersimpan = array_column($this->db->get($this->table)->result_array(), 'nilai', 'kunci');
			$this->cache = array_merge(self::BAWAAN, array_intersect_key($tersimpan, self::BAWAAN));
		}
		return $this->cache;
	}

	public function nilai($kunci)
	{
		$s = $this->semua();
		return isset($s[$kunci]) ? $s[$kunci] : NULL;
	}

	/** Hanya kunci yang dikenal yang disimpan; field lain dari request diabaikan */
	public function simpan(array $data)
	{
		$now = date('Y-m-d H:i:s');
		foreach (array_intersect_key($data, self::BAWAAN) as $kunci => $nilai)
		{
			$this->db->replace($this->table, array('kunci' => $kunci, 'nilai' => (string) $nilai, 'updated_at' => $now));
		}
		$this->cache = NULL;
	}

	/** @return array daftar rekening: array(bank, nomor, nama) */
	public function rekening()
	{
		$hasil = array();
		foreach (preg_split('/\R/', (string) $this->nilai('rekening')) as $baris)
		{
			$bagian = array_map('trim', explode('|', $baris));
			if (count($bagian) === 3 && $bagian[0] !== '' && $bagian[1] !== '' && $bagian[2] !== '')
			{
				$hasil[] = (object) array('bank' => $bagian[0], 'nomor' => $bagian[1], 'nama' => $bagian[2]);
			}
		}
		return $hasil;
	}

	public function kurir()
	{
		return array_values(array_filter(array_map('trim', explode(',', (string) $this->nilai('kurir')))));
	}

	/** Checkout hanya dibuka bila sudah ada rekening tujuan dan minimal satu kurir */
	public function checkout_siap()
	{
		return $this->rekening() !== array() && $this->kurir() !== array();
	}

	public function ongkir($subtotal)
	{
		$gratis = (int) $this->nilai('gratis_ongkir');
		return ($gratis > 0 && $subtotal >= $gratis) ? 0 : (int) $this->nilai('ongkir');
	}
}
