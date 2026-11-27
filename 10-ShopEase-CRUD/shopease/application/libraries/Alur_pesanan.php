<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Alur pesanan ShopEase.
 * Semua perubahan status lewat pindah(), yang (1) memeriksa tabel TRANSISI, termasuk
 * peran yang boleh menjalankan langkah itu, dan (2) mencatat riwayat di transaksi yang sama.
 * Jadi tidak ada controller yang perlu ingat menulis riwayat, dan riwayat tidak mungkin
 * berbeda dengan status pesanan.
 */
class Alur_pesanan
{
	/** aksi => array(dari status, ke status, peran yang boleh) */
	const TRANSISI = array(
		'bayar'           => array(array('menunggu_pembayaran'), 'menunggu_verifikasi', array('customer')),
		'terima'          => array(array('menunggu_verifikasi'), 'diproses', array('admin')),
		'tolak'           => array(array('menunggu_verifikasi'), 'menunggu_pembayaran', array('admin')),
		'kirim'           => array(array('diproses'), 'dikirim', array('operator', 'admin')),
		'selesai'         => array(array('dikirim'), 'selesai', array('customer', 'operator', 'admin')),
		'batal_pelanggan' => array(array('menunggu_pembayaran'), 'dibatalkan', array('customer')),
		'batal_admin'     => array(array('menunggu_pembayaran', 'menunggu_verifikasi', 'diproses'), 'dibatalkan', array('admin')),
	);

	/** @var CI_Controller */
	protected $CI;

	public function __construct()
	{
		$this->CI =& get_instance();
		$this->CI->load->model(array('pesanan_model', 'riwayat_model', 'pengaturan_model', 'keranjang_model'));
	}

	/** Untuk view: apakah tombol aksi ini boleh ditampilkan */
	public static function boleh($aksi, $status, $peran)
	{
		$t = self::TRANSISI[$aksi];
		return in_array($status, $t[0], TRUE) && in_array($peran, $t[2], TRUE);
	}

	/* ================= checkout ================= */

	/**
	 * Buat pesanan dari keranjang pelanggan dalam satu transaksi.
	 * @return string kode pesanan
	 * @throws RuntimeException berisi pesan yang aman ditampilkan ke pelanggan
	 */
	public function checkout($user, $alamat, $kurir, $catatan)
	{
		$db = $this->CI->db;
		$peng = $this->CI->pengaturan_model;
		if ( ! $peng->checkout_siap())
		{
			throw new RuntimeException('Checkout belum dibuka karena toko belum mengatur rekening tujuan pembayaran.');
		}
		if ( ! in_array($kurir, $peng->kurir(), TRUE))
		{
			throw new RuntimeException('Pilih kurir pengiriman.');
		}

		$db->trans_begin();
		try
		{
			$keranjang = $db->get_where('keranjang', array('user_id' => (int) $user->id_user))->result();
			if ( ! $keranjang) throw new RuntimeException('Keranjangmu kosong.');

			$subtotal = 0;
			$baris = array();
			foreach ($keranjang as $k)
			{
				// kunci baris produk agar stok tidak dipakai dua pesanan sekaligus
				$p = $db->query('SELECT p.*, k.aktif AS kategori_aktif FROM produk p JOIN kategori k ON k.id = p.kategori_id
					WHERE p.id = ? FOR UPDATE', array($k->produk_id))->row();
				if ( ! $p || ! $p->aktif || ! $p->kategori_aktif) throw new RuntimeException('Ada produk di keranjang yang sudah tidak dijual. Periksa keranjang.');
				if ($k->qty > $p->stok) throw new RuntimeException('Stok "'.$p->nama.'" tinggal '.$p->stok.'. Periksa keranjang.');
				// harga bisa diubah admin setelah barang masuk keranjang: pelanggan harus menyetujuinya dulu
				if ((int) $p->harga !== (int) $k->harga)
				{
					throw new RuntimeException('Harga "'.$p->nama.'" berubah dari '.rupiah($k->harga).' menjadi '.rupiah($p->harga).'. Setujui harga baru di keranjang.');
				}
				$baris[] = array($p, (int) $k->qty);
				$subtotal += (int) $p->harga * (int) $k->qty;
			}

			$ongkir = $peng->ongkir($subtotal);
			$now = date('Y-m-d H:i:s');
			$db->insert('pesanan', array(
				'kode' => uniqid('tmp'), 'user_id' => (int) $user->id_user, 'status' => 'menunggu_pembayaran',
				'penerima' => $alamat->penerima, 'telepon' => $alamat->telepon, 'alamat_kirim' => Alamat_model::teks($alamat),
				'kurir' => $kurir, 'subtotal' => $subtotal, 'ongkir' => $ongkir, 'total' => $subtotal + $ongkir,
				'catatan' => $catatan !== '' ? mb_substr($catatan, 0, 255) : NULL, 'created_at' => $now,
			));
			$id = $db->insert_id();
			$kode = 'SE'.date('ymd').'-'.str_pad($id, 4, '0', STR_PAD_LEFT);
			$db->update('pesanan', array('kode' => $kode), array('id' => $id));

			foreach ($baris as $b)
			{
				list($p, $qty) = $b;
				$db->insert('pesanan_item', array('pesanan_id' => $id, 'produk_id' => $p->id, 'nama_produk' => $p->nama,
					'harga' => $p->harga, 'qty' => $qty, 'subtotal' => $p->harga * $qty));
				// stok langsung dipesan; dikembalikan bila pesanan dibatalkan
				$db->set('stok', 'stok - '.(int) $qty, FALSE)->where('id', $p->id)->update('produk');
			}
			$db->delete('keranjang', array('user_id' => (int) $user->id_user));
			$this->CI->riwayat_model->catat($id, NULL, 'menunggu_pembayaran', $user->id_user, NULL);

			if ($db->trans_status() === FALSE) throw new RuntimeException('Pesanan gagal disimpan. Coba lagi.');
			$db->trans_commit();
			return $kode;
		}
		catch (Exception $e)
		{
			$db->trans_rollback();
			throw $e;
		}
	}

	/* ================= pembayaran ================= */

	public function unggah_bukti($pesanan, $user, $bank, $pengirim, $jumlah, $file)
	{
		return $this->_transaksi(function ($db) use ($pesanan, $user, $bank, $pengirim, $jumlah, $file) {
			$db->insert('pembayaran', array('pesanan_id' => $pesanan->id, 'bank_tujuan' => $bank, 'nama_pengirim' => $pengirim,
				'jumlah' => (int) $jumlah, 'bukti' => $file, 'status' => 'menunggu', 'created_at' => date('Y-m-d H:i:s')));
			$this->_pindah($pesanan->id, 'bayar', $user->id_user, 'customer', 'Transfer '.$bank.' a.n. '.$pengirim);
		});
	}

	public function verifikasi($pembayaran, $admin, $terima, $alasan = '')
	{
		return $this->_transaksi(function ($db) use ($pembayaran, $admin, $terima, $alasan) {
			$b = $db->query('SELECT * FROM pembayaran WHERE id = ? FOR UPDATE', array($pembayaran->id))->row();
			if ( ! $b || $b->status !== 'menunggu') throw new RuntimeException('Pembayaran ini sudah diperiksa.');
			$db->update('pembayaran', array('status' => $terima ? 'diterima' : 'ditolak', 'alasan' => $terima ? NULL : $alasan,
				'diverifikasi_oleh' => $admin->id_user, 'diverifikasi_at' => date('Y-m-d H:i:s')), array('id' => $b->id));
			if ($terima)
			{
				$this->_pindah($b->pesanan_id, 'terima', $admin->id_user, 'admin', 'Pembayaran diterima');
				$this->_ubah_terjual($b->pesanan_id, +1);
			}
			else
			{
				$this->_pindah($b->pesanan_id, 'tolak', $admin->id_user, 'admin', 'Bukti ditolak: '.$alasan);
			}
		});
	}

	/* ================= pengiriman ================= */

	public function kirim($pesanan, $oleh, $resi)
	{
		return $this->_transaksi(function ($db) use ($pesanan, $oleh, $resi) {
			$db->update('pesanan', array('resi' => $resi), array('id' => $pesanan->id));
			$this->_pindah($pesanan->id, 'kirim', $oleh->id_user, $oleh->role, $pesanan->kurir.' '.$resi);
		});
	}

	public function selesai($pesanan, $oleh)
	{
		return $this->_transaksi(function () use ($pesanan, $oleh) {
			$this->_pindah($pesanan->id, 'selesai', $oleh->id_user, $oleh->role, $oleh->role === 'customer' ? 'Barang diterima' : 'Ditandai selesai oleh petugas');
		});
	}

	/* ================= pembatalan ================= */

	public function batal($pesanan, $oleh, $alasan = '')
	{
		$aksi = $oleh->role === 'admin' ? 'batal_admin' : 'batal_pelanggan';
		return $this->_transaksi(function ($db) use ($pesanan, $oleh, $aksi, $alasan) {
			$dari = $this->_pindah($pesanan->id, $aksi, $oleh->id_user, $oleh->role,
				($oleh->role === 'admin' ? 'Dibatalkan admin' : 'Dibatalkan pelanggan').($alasan !== '' ? ': '.$alasan : '').', stok dikembalikan');
			foreach ($this->CI->pesanan_model->items($pesanan->id) as $it)
			{
				if ($it->produk_id) $db->set('stok', 'stok + '.(int) $it->qty, FALSE)->where('id', $it->produk_id)->update('produk');
			}
			if ($dari === 'diproses') $this->_ubah_terjual($pesanan->id, -1);
			$db->update('pembayaran', array('status' => 'ditolak', 'alasan' => 'Pesanan dibatalkan'), array('pesanan_id' => $pesanan->id, 'status' => 'menunggu'));
		});
	}

	/* ================= internal ================= */

	/**
	 * Satu-satunya tempat status pesanan berubah.
	 * @return string status asal
	 */
	private function _pindah($pesanan_id, $aksi, $oleh_id, $peran, $catatan)
	{
		$row = $this->CI->db->query('SELECT status FROM pesanan WHERE id = ? FOR UPDATE', array($pesanan_id))->row();
		if ( ! $row) throw new RuntimeException('Pesanan tidak ditemukan.');
		list($dari_boleh, $ke, $peran_boleh) = self::TRANSISI[$aksi];
		if ( ! in_array($row->status, $dari_boleh, TRUE))
		{
			throw new RuntimeException('Pesanan berstatus "'.Pesanan_model::STATUS[$row->status][0].'" tidak bisa diproses dengan langkah ini.');
		}
		if ( ! in_array($peran, $peran_boleh, TRUE))
		{
			throw new RuntimeException('Peranmu tidak boleh menjalankan langkah ini.');
		}
		$this->CI->db->update('pesanan', array('status' => $ke, 'updated_at' => date('Y-m-d H:i:s')), array('id' => $pesanan_id));
		$this->CI->riwayat_model->catat($pesanan_id, $row->status, $ke, $oleh_id, $catatan);
		return $row->status;
	}

	private function _ubah_terjual($pesanan_id, $arah)
	{
		foreach ($this->CI->pesanan_model->items($pesanan_id) as $it)
		{
			if ( ! $it->produk_id) continue;
			$ekspresi = $arah > 0 ? 'terjual + '.(int) $it->qty : 'GREATEST(terjual - '.(int) $it->qty.', 0)';
			$this->CI->db->set('terjual', $ekspresi, FALSE)->where('id', $it->produk_id)->update('produk');
		}
	}

	/** Jalankan $fn dalam transaksi; RuntimeException diteruskan setelah rollback */
	private function _transaksi($fn)
	{
		$db = $this->CI->db;
		$db->trans_begin();
		try
		{
			$fn($db);
			if ($db->trans_status() === FALSE) throw new RuntimeException('Perubahan gagal disimpan. Coba lagi.');
			$db->trans_commit();
			return TRUE;
		}
		catch (Exception $e)
		{
			$db->trans_rollback();
			throw $e;
		}
	}
}
