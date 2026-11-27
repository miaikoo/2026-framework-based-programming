<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * /panel/pengaturan — pengaturan toko (admin).
 * Ongkir, gratis ongkir, rekening tujuan, instruksi pembayaran, kurir, kontak, promo.
 * Checkout pelanggan tertutup selama belum ada rekening tujuan yang valid.
 */
class Pengaturan extends Panel_Controller
{
	public function index()
	{
		if ($this->input->method() === 'post')
		{
			$this->form_validation->set_rules('ongkir', 'Ongkos kirim', 'trim|required|is_natural|less_than[1000000]');
			$this->form_validation->set_rules('gratis_ongkir', 'Batas gratis ongkir', 'trim|required|is_natural|less_than[100000000]');
			$this->form_validation->set_rules('rekening', 'Rekening tujuan', array('trim', 'max_length[600]',
				array('format_rekening', array($this, '_format_rekening'))));
			$this->form_validation->set_rules('instruksi', 'Instruksi pembayaran', 'trim|max_length[600]');
			$this->form_validation->set_rules('kurir', 'Kurir', 'trim|required|max_length[200]');
			$this->form_validation->set_rules('whatsapp', 'WhatsApp', 'trim|max_length[20]');
			$this->form_validation->set_rules('email', 'Email toko', 'trim|valid_email|max_length[100]');
			$this->form_validation->set_rules('jam_cs', 'Jam layanan', 'trim|max_length[60]');
			$this->form_validation->set_rules('alamat_toko', 'Alamat toko', 'trim|max_length[120]');
			$this->form_validation->set_rules('promo_judul', 'Judul promo', 'trim|max_length[60]');
			$this->form_validation->set_rules('promo_ket', 'Keterangan promo', 'trim|max_length[160]');
			$this->form_validation->set_rules('promo_selesai', 'Promo berakhir', array('trim',
				array('tanggal_valid', function ($v) { return $v === '' || strtotime($v) !== FALSE; })),
				array('tanggal_valid' => 'Tanggal promo berakhir tidak valid.'));

			if ($this->form_validation->run())
			{
				$data = $this->input->post(NULL, TRUE);
				$data['rekening'] = implode("\n", array_filter(array_map('trim', preg_split('/\R/', (string) $data['rekening']))));
				$data['promo_selesai'] = $data['promo_selesai'] !== '' ? date('Y-m-d H:i:s', strtotime($data['promo_selesai'])) : '';
				$this->pengaturan_model->simpan($data);
				$this->sukses($this->pengaturan_model->checkout_siap()
					? 'Pengaturan toko disimpan.'
					: 'Pengaturan disimpan. Checkout pelanggan DITUTUP sampai ada rekening tujuan dan kurir.');
				redirect('panel/pengaturan');
			}
		}

		$this->render('panel/pengaturan/index', array(
			'title' => 'Pengaturan toko — Panel ShopEase',
			's'     => $this->pengaturan_model->semua(),
			'siap'  => $this->pengaturan_model->checkout_siap(),
		));
	}

	/** Setiap baris rekening harus "Bank | Nomor | Atas nama"; pesan menyebut baris yang salah */
	public function _format_rekening($nilai)
	{
		foreach (preg_split('/\R/', (string) $nilai) as $i => $baris)
		{
			if (trim($baris) === '') continue;
			$bagian = array_filter(array_map('trim', explode('|', $baris)), 'strlen');
			if (count($bagian) !== 3)
			{
				$this->form_validation->set_message('format_rekening', 'Baris '.($i + 1).' rekening harus berformat "Bank | Nomor | Atas nama".');
				return FALSE;
			}
		}
		return TRUE;
	}
}
