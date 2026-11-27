<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Katalog untuk pembeli (dibaca dari database sejak Tugas 10).
 * Satu-satunya tempat aturan "boleh dilihat pembeli": produk aktif DAN kategorinya aktif.
 * Dipakai beranda, kategori, pencarian, detail produk, keranjang, dan checkout.
 *
 * Bentuk objek produk sama dengan Tugas 8 agar view toko tidak perlu ditulis ulang:
 *   harga        = harga sebelum diskon (untuk dicoret) atau harga jual bila tidak promo
 *   harga_akhir  = harga jual yang benar-benar dibayar
 *   diskon       = persen potongan (0 bila tidak promo)
 */
class Katalog_model extends CI_Model
{
	/** @return CI_DB_query_builder query dasar produk yang tampil di toko */
	private function _dasar()
	{
		return $this->db->select('p.*, k.slug AS kategori, k.nama AS kategori_nama')
			->from('produk p')
			->join('kategori k', 'k.id = p.kategori_id')
			->where(array('p.aktif' => 1, 'k.aktif' => 1));
	}

	private function _hasil($query)
	{
		return array_map(array($this, '_lengkapi'), $query->get()->result());
	}

	/* ---------------- kategori ---------------- */

	public function kategori()
	{
		return $this->db->select('k.*, COUNT(p.id) AS jumlah', FALSE)
			->from('kategori k')
			->join('produk p', 'p.kategori_id = k.id AND p.aktif = 1', 'left')
			->where('k.aktif', 1)->group_by('k.id')->order_by('k.id')->get()->result();
	}

	public function kategori_by_slug($slug)
	{
		return $this->db->get_where('kategori', array('slug' => (string) $slug, 'aktif' => 1))->row();
	}

	/* ---------------- produk ---------------- */

	public function semua()
	{
		return $this->_hasil($this->_dasar()->order_by('p.created_at', 'DESC'));
	}

	public function jumlah()
	{
		return $this->_dasar()->count_all_results();
	}

	public function by_slug($slug)
	{
		$r = $this->_dasar()->where('p.slug', (string) $slug)->get()->row();
		return $r ? $this->_lengkapi($r) : NULL;
	}

	/** Dipakai keranjang & checkout: produk yang masih boleh dibeli */
	public function by_id($id)
	{
		$r = $this->_dasar()->where('p.id', (int) $id)->get()->row();
		return $r ? $this->_lengkapi($r) : NULL;
	}

	public function by_kategori($slug, $urut = NULL)
	{
		$this->_dasar()->where('k.slug', (string) $slug);
		$this->_urut($urut);
		return $this->_hasil($this->db);
	}

	public function terbaru($limit = 4)
	{
		return $this->_hasil($this->_dasar()->order_by('p.created_at', 'DESC')->limit($limit));
	}

	public function terlaris($limit = 5)
	{
		return $this->_hasil($this->_dasar()->order_by('p.terjual', 'DESC')->limit($limit));
	}

	public function unggulan($limit = 4)
	{
		return $this->_hasil($this->_dasar()->where('p.unggulan', 1)->order_by('p.terjual', 'DESC')->limit($limit));
	}

	public function cari($kata)
	{
		$kata = trim((string) $kata);
		if ($kata === '') return array();
		return $this->_hasil($this->_dasar()->group_start()->like('p.nama', $kata)->or_like('p.deskripsi', $kata)
			->or_like('p.skala', $kata)->or_like('p.bahan', $kata)->group_end()->order_by('p.terjual', 'DESC'));
	}

	public function serupa($produk, $limit = 3)
	{
		return $this->_hasil($this->_dasar()->where('p.kategori_id', $produk->kategori_id)->where('p.id !=', $produk->id)
			->order_by('p.terjual', 'DESC')->limit($limit));
	}

	/** Promo aktif: judul & batas waktu dari pengaturan, produknya yang punya harga coret */
	public function promo_aktif()
	{
		$this->load->model('pengaturan_model');
		$s = $this->pengaturan_model->semua();
		if ($s['promo_judul'] === '' || ($s['promo_selesai'] !== '' && $s['promo_selesai'] < date('Y-m-d H:i:s')))
		{
			return NULL;
		}
		$produk = $this->_hasil($this->_dasar()->where('p.harga_coret > p.harga', NULL, FALSE)->order_by('p.harga_coret - p.harga', 'DESC', FALSE)->limit(3));
		if ( ! $produk) return NULL;
		return (object) array('judul' => $s['promo_judul'], 'ket' => $s['promo_ket'], 'selesai' => $s['promo_selesai'], 'produk' => $produk);
	}

	/* ---------------- konten pendukung ---------------- */

	public function testimoni()
	{
		return array(
			(object) array('nama' => 'Raka Aditama', 'kota' => 'Semarang',  'produk' => 'Lokomotif Uap C28', 'isi' => 'Detail roda dan cerobongnya rapi sekali. Dikemas dengan busa tebal, sampai di rumah tanpa lecet.'),
			(object) array('nama' => 'Laras Wening', 'kota' => 'Bandung',   'produk' => 'Becak Jogja',      'isi' => 'Beli untuk oleh-oleh teman kantor. Admin cepat membalas waktu saya tanya ongkir ke Bandung.'),
			(object) array('nama' => 'Yosef Hartono', 'kota' => 'Surabaya', 'produk' => 'Kapal Pinisi Layar Kayu', 'isi' => 'Layarnya kain asli, bukan plastik. Sekarang jadi pajangan utama di ruang tamu.'),
		);
	}

	public function langkah_belanja()
	{
		return array(
			(object) array('judul' => 'Masukkan ke keranjang', 'isi' => 'Pilih miniatur dan simpan di keranjang. Isi keranjang tersimpan di akunmu.'),
			(object) array('judul' => 'Pilih alamat & kurir', 'isi' => 'Alamat utama dari buku alamat langsung terpilih; ongkos kirim dihitung otomatis.'),
			(object) array('judul' => 'Transfer pembayaran', 'isi' => 'Transfer ke salah satu rekening toko sesuai total pesanan.'),
			(object) array('judul' => 'Unggah bukti transfer', 'isi' => 'Admin memeriksa bukti lalu pesanan masuk antrean gudang.'),
			(object) array('judul' => 'Pesanan dikirim', 'isi' => 'Nomor resi tampil di halaman pesanan. Konfirmasi setelah barang diterima.'),
		);
	}

	/** Info layanan untuk footer & halaman kontak, dari pengaturan toko */
	public function layanan()
	{
		$this->load->model('pengaturan_model');
		$s = $this->pengaturan_model->semua();
		return (object) array(
			'kurir'  => $this->pengaturan_model->kurir(),
			'bank'   => array_map(function ($r) { return $r->bank; }, $this->pengaturan_model->rekening()),
			'cs'     => array('wa' => $s['whatsapp'], 'email' => $s['email'], 'jam' => $s['jam_cs']),
			'alamat' => $s['alamat_toko'],
		);
	}

	/* ---------------- internal ---------------- */

	private function _urut($urut)
	{
		switch ($urut)
		{
			case 'murah':    $this->db->order_by('p.harga', 'ASC'); break;
			case 'mahal':    $this->db->order_by('p.harga', 'DESC'); break;
			case 'terlaris': $this->db->order_by('p.terjual', 'DESC'); break;
			default:         $this->db->order_by('p.created_at', 'DESC');
		}
	}

	private function _lengkapi($p)
	{
		$jual = (int) $p->harga;
		$coret = $p->harga_coret !== NULL && (int) $p->harga_coret > $jual ? (int) $p->harga_coret : NULL;
		$p->harga_akhir = $jual;
		$p->harga = $coret ?: $jual;
		$p->diskon = $coret ? (int) round(($coret - $jual) / $coret * 100) : 0;
		$p->gambar = 'assets/img/produk/'.$p->gambar;
		$p->masuk = $p->created_at;
		$p->baru = strtotime($p->created_at) >= strtotime('-14 days');
		$p->stok = (int) $p->stok;
		$p->terjual = (int) $p->terjual;
		return $p;
	}
}
