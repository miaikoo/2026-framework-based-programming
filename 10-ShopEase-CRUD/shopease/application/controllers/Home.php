<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Landing page dan penjelajahan katalog.
 *   /                  index()      landing page
 *   /kategori/kereta   kategori()   produk per kategori
 *   /cari?q=...        cari()       hasil pencarian
 *   /langganan         langganan()  (POST) daftar newsletter promo
 */
class Home extends MY_Controller
{
	public function index()
	{
		// etalase utama = produk yang ditandai "unggulan" dari form produk admin
		$unggulan = $this->katalog_model->unggulan(4);
		$this->render('home/landing', array(
			'title'     => 'ShopEase — Toko Miniatur & Koleksi',
			'unggulan'  => $unggulan ? $unggulan[0] : NULL,
			'pajangan'  => array_slice($unggulan, 1, 3),
			'terbaru'   => $this->katalog_model->terbaru(4),
			'terlaris'  => $this->katalog_model->terlaris(5),
			'promo'     => $this->katalog_model->promo_aktif(),
			'langkah'   => $this->katalog_model->langkah_belanja(),
			'testimoni' => $this->katalog_model->testimoni(),
			'total_produk' => $this->katalog_model->jumlah(),
		));
	}

	public function kategori($slug = NULL)
	{
		$kategori = $this->katalog_model->kategori_by_slug($slug);
		if ( ! $kategori)
		{
			$this->tidak_ada();
		}

		$urut = $this->input->get('urut', TRUE);
		$produk = $this->katalog_model->by_kategori($slug, $urut);

		$this->render('home/daftar', array(
			'title'    => $kategori->nama.' — ShopEase',
			'judul'    => $kategori->nama,
			'subjudul' => (string) $kategori->deskripsi,
			'produk'   => $produk,
			'aktif'    => $slug,
			'urut'     => $urut,
		));
	}

	public function cari()
	{
		$q = trim((string) $this->input->get('q', TRUE));
		$produk = $this->katalog_model->cari($q);

		$this->render('home/daftar', array(
			'title'    => 'Cari "'.$q.'" — ShopEase',
			'judul'    => $q === '' ? 'Cari miniatur' : 'Hasil untuk "'.$q.'"',
			'subjudul' => $q === '' ? 'Ketik nama miniatur, skala, atau bahan.' : count($produk).' miniatur ditemukan.',
			'produk'   => $produk,
			'aktif'    => NULL,
			'urut'     => NULL,
			'q'        => $q,
		));
	}

	public function langganan()
	{
		if ($this->input->method() !== 'post')
		{
			redirect('');
		}

		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[100]');
		if ($this->form_validation->run())
		{
			// Belum ada database: email cukup diingat di session agar form berubah jadi pesan terima kasih.
			$this->session->set_userdata('pelanggan_newsletter', $this->input->post('email', TRUE));
			$this->session->set_flashdata('newsletter', array('ok' => TRUE, 'pesan' => 'Terdaftar. Info diskon berikutnya dikirim ke '.$this->input->post('email', TRUE).'.'));
		}
		else
		{
			$this->session->set_flashdata('newsletter', array('ok' => FALSE, 'pesan' => strip_tags(form_error('email'))));
		}
		redirect('#newsletter');
	}
}
