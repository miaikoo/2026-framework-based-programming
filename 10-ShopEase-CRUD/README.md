# Tugas 10 PBKK — CRUD dengan CodeIgniter 3: ShopEase Lengkap

Tugas ini melanjutkan **ShopEase** dari [Tugas 8](../8-ShopEase-Landing) (landing page) dan [Tugas 9](../9-ShopEase-Auth) (autentikasi) sampai alurnya bisa dijalankan seperti toko sungguhan. Katalog yang sebelumnya berupa array dipindah ke **MySQL** dan dikelola lewat **CRUD**, lalu ditambahkan keranjang, buku alamat, checkout, pembayaran manual, pengiriman, dan panel untuk admin serta staf gudang. Semua dibangun dengan **CodeIgniter 3.1.13**.

> Versi siap-tempel untuk Blogspot ada di [`blogspot.html`](blogspot.html) — Blogger → New Post → ikon pensil → **HTML view** → paste seluruh isinya.

![Dashboard admin](screenshots/s10-03-panel-dashboard-admin.png)

## CRUD yang dibuat

| Data | Create | Read | Update | Delete | Siapa |
|---|:-:|:-:|:-:|:-:|---|
| **Kategori** | ✓ | ✓ | ✓ + aktif/nonaktif | ✓ (ditolak bila masih berisi produk) | admin |
| **Produk** | ✓ + upload foto | ✓ cari, filter, paginasi | ✓ (harga, stok, unggulan, harga coret) | ✓ (produk yang pernah dipesan hanya dinonaktifkan) | admin |
| **Buku alamat** | ✓ | ✓ | ✓ + jadikan utama | ✓ (alamat utama diwariskan) | pelanggan |
| **Keranjang** | ✓ | ✓ | ✓ jumlah, setujui harga baru | ✓ | tamu & pelanggan |
| **Pesanan** | ✓ checkout | ✓ pelanggan, admin, gudang | ✓ status lewat alur (bayar, verifikasi, kirim, selesai) | batal (stok dikembalikan) | sesuai peran |
| **Pengaturan toko** | — | ✓ | ✓ ongkir, rekening, kurir, kontak, promo | — | admin |
| **Pengguna** | daftar (Tugas 9) | ✓ | ✓ peran | ✓ (ditolak bila punya pesanan) | admin |

## Hak akses

Peran `operator` dari Tugas 9 dipakai sebagai **staf gudang**.

| Fitur | Tamu | Pelanggan | Staf gudang | Admin |
|---|:-:|:-:|:-:|:-:|
| Beranda, katalog, detail produk, kontak | ✓ | ✓ | ✓ | ✓ |
| Daftar & masuk | ✓ | | | |
| Keranjang | ✓ (session) | ✓ (database) | | |
| Akun saya | | ✓ | ✓ | ✓ |
| Buku alamat, checkout, pesanan sendiri | | ✓ | | |
| Panel: dashboard, antrean pengiriman (Diproses/Dikirim/Selesai), input resi, tandai selesai | | | ✓ | ✓ |
| Semua pesanan, verifikasi bayar, batal pesanan | | | | ✓ |
| Kategori, produk, pengguna, riwayat masuk, laporan, pengaturan | | | | ✓ |

Semua aturan ini ada di satu file, [`config/akses.php`](shopease/application/config/akses.php). Hook `Penjaga_akses` memilih aturan dengan **awalan URL terpanjang**. Contohnya, `panel` boleh dibuka gudang & admin, tetapi `panel/produk` khusus admin. Data milik orang lain (pesanan, alamat) dan pesanan yang belum dibayar bagi staf gudang dijawab **404**, bukan 403, supaya ID/kode tidak bisa ditebak.

## Cara menjalankan

1. Start **Apache** dan **MySQL** di XAMPP.
2. Import `database/db_shopease.sql` (phpMyAdmin → Import, atau `mysql -u root < database/db_shopease.sql`). Database ini adalah lanjutan Tugas 9, jadi aplikasi Tugas 9 tetap berjalan dengan database yang sama.
3. Letakkan folder di `htdocs` (misalnya junction `htdocs\pbkk10` → folder ini), lalu buka **http://localhost/pbkk10/shopease/**

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@shopease.test` | `shopease123` |
| Staf gudang | `gudang@shopease.test` | `shopease123` |
| Pelanggan | `raka@shopease.test`, `laras@shopease.test`, `yosef@shopease.test` | `shopease123` |

Data contoh: 5 kategori, 14 produk (4 unggulan, 3 berharga coret), 4 alamat, 8 pesanan di semua status beserta pembayaran dan 25 baris riwayat yang waktunya berurutan, serta keranjang Raka berisi 2 produk.

## Struktur yang berubah dari Tugas 9

```
10-ShopEase-CRUD/
├── database/db_shopease.sql             ← + kategori, produk, keranjang, alamat, pesanan, pesanan_item,
│                                            pembayaran, pesanan_riwayat, pengaturan
└── shopease/
    ├── storage/bukti/                   ← bukti transfer (privat, ditolak .htaccess)
    └── application/
        ├── config/akses.php             ← aturan per awalan URL + 'tamu'
        ├── hooks/Penjaga_akses.php      ← pencocokan awalan terpanjang
        ├── core/MY_Controller.php       ← + Panel_Controller (layout panel)
        ├── libraries/
        │   ├── Alur_pesanan.php         ← checkout & semua perpindahan status + riwayat
        │   └── Keranjang_toko.php       ← keranjang tamu (session) & pelanggan (database)
        ├── models/
        │   ├── Katalog_model.php        ← katalog untuk pembeli (kini dari database)
        │   ├── Kategori_model.php, Produk_model.php       ← CRUD admin
        │   ├── Keranjang_model.php, Alamat_model.php
        │   ├── Pesanan_model.php, Pembayaran_model.php, Riwayat_model.php
        │   └── Pengaturan_model.php     ← kunci-nilai
        ├── controllers/
        │   ├── Keranjang.php, Checkout.php, Pesanan.php, Alamat.php
        │   └── panel/  Dashboard, Kategori, Produk, Pesanan, Pembayaran,
        │               Pengguna, Riwayat_masuk, Laporan, Pengaturan
        └── views/
            ├── layouts/panel.php        ← sidebar per peran, menu lipat di HP
            ├── komponen/riwayat.php, form_alamat.php      ← dipakai ulang
            ├── keranjang/, checkout/, pesanan/, akun/alamat*.php
            └── panel/...
```

## Bagian 1. Database

Relasi baru (tabel Tugas 9 tidak berubah):

```
kategori 1 ── N produk                    (RESTRICT: kategori berisi produk tidak bisa dihapus)
users    1 ── N keranjang N ── 1 produk   (keranjang.harga = harga saat dimasukkan)
users    1 ── N alamat                    (tepat satu alamat utama)
users    1 ── N pesanan                   (RESTRICT: pelanggan yang punya pesanan tidak bisa dihapus)
pesanan  1 ── N pesanan_item ── 0..1 produk   (SET NULL; item menyimpan nama & harga sendiri)
pesanan  1 ── N pembayaran                (bukti ditolak → unggah ulang = baris baru)
pesanan  1 ── N pesanan_riwayat           (dari, ke, oleh, catatan, waktu)
pengaturan                                (kunci-nilai, tanpa relasi)
```

Keputusan penting:
- **Pesanan menyimpan salinan**: alamat kirim (teks), nama & harga produk di `pesanan_item`. Mengubah atau menghapus alamat/produk tidak mengubah pesanan lama.
- **`produk.harga_coret`** menggantikan promo array di Tugas 8. Bagian promo di beranda menampilkan produk yang punya harga coret, dengan judul dan batas waktu dari pengaturan.
- **`pengaturan` berbentuk kunci-nilai**, sehingga menambah pengaturan baru tidak perlu `ALTER TABLE`.

## Bagian 2. CRUD kategori & produk (admin)

**Kategori** — `Kategori_model::rules()` memakai aturan *callable* CI3 untuk memeriksa slug unik kecuali milik kategori yang sedang diedit:

```php
array('field' => 'slug', 'label' => 'Slug', 'rules' => array('trim', 'required', 'max_length[70]',
    'regex_match[/^[a-z0-9]+(-[a-z0-9]+)*$/]',
    array('slug_unik', function ($slug) use ($id) { return ! $this->slug_dipakai($slug, $id); })),
    'errors' => array('slug_unik' => 'Slug ini sudah dipakai kategori lain.')),
```

- **Nonaktifkan** kategori menyembunyikan semua produknya dari toko, tetapi **tidak mengubah `produk.aktif`**. Saat kategori diaktifkan lagi, produk yang memang aktif langsung muncul kembali.
- **Hapus** ditolak bila kategori masih berisi produk (sesuai FK `RESTRICT`), dengan pesan agar produknya dipindah atau kategorinya dinonaktifkan.

**Produk** — form tambah/ubah memakai satu method `_form()`:
- Upload foto memakai library Upload (JPG/PNG/WEBP, maks. 2 MB, nama file dari slug). Foto lama dihapus saat diganti, dan ada pratinjau sebelum diunggah.
- Slug terisi otomatis dari nama, selama belum diubah manual.
- Validasi: skala harus berformat `1:87`, harga coret harus lebih tinggi dari harga jual, deskripsi minimal 20 karakter.
- Daftar produk punya pencarian, filter kategori/status (aktif, nonaktif, habis, unggulan), dan paginasi 10 per halaman.
- **Hapus produk yang pernah dipesan** tidak menghapus barisnya; produk cukup dinonaktifkan supaya riwayat pesanan tetap utuh. Produk yang belum pernah dipesan benar-benar dihapus beserta fotonya.

**Satu aturan "boleh dilihat pembeli"** — `Katalog_model::_dasar()` selalu memakai `produk.aktif = 1 AND kategori.aktif = 1`. Beranda, kategori, pencarian, detail, keranjang, dan checkout semuanya memanggil model ini, jadi satu perubahan berlaku di semua tempat.

## Bagian 3. Keranjang & harga yang berubah

- `Keranjang_toko` menyatukan dua jenis keranjang. **Tamu** disimpan di session; **pelanggan** disimpan di tabel `keranjang`. Saat tamu masuk atau daftar sebagai pelanggan, isinya digabung ke database (`gabung_ke()`).
- Kolom `keranjang.harga` menyimpan harga saat produk dimasukkan. Bila admin mengubah harga, baris itu ditandai, harga lama dicoret, dan tombol Checkout dinonaktifkan sampai pelanggan menekan **Setujui harga baru**:

```php
UPDATE keranjang c JOIN produk p ON p.id = c.produk_id SET c.harga = p.harga
WHERE c.user_id = ? AND c.harga <> p.harga
```

Pemeriksaan yang sama diulang di dalam transaksi checkout, setelah baris produk dikunci dengan `SELECT ... FOR UPDATE`. Jadi request `POST /checkout` buatan pun tetap ditolak.

## Bagian 4. Buku alamat

Aturannya: pelanggan yang punya alamat **selalu punya tepat satu alamat utama**.
- Alamat pertama otomatis menjadi utama.
- `jadikan_utama()` mematikan semua lalu menyalakan satu alamat, dalam satu transaksi.
- Bila alamat utama dihapus, alamat tertua yang tersisa menggantikannya.
- Alamat utama otomatis terpilih di checkout. Maksimal 5 alamat.
- Alamat dicari selalu bersama `user_id` pemiliknya; alamat milik orang lain dijawab 404.

## Bagian 5. Alur pesanan & riwayat status

Semua perpindahan status didefinisikan di satu tabel transisi, **lengkap dengan peran yang boleh menjalankannya**:

```php
const TRANSISI = array(
    'bayar'           => array(array('menunggu_pembayaran'), 'menunggu_verifikasi', array('customer')),
    'terima'          => array(array('menunggu_verifikasi'), 'diproses', array('admin')),
    'tolak'           => array(array('menunggu_verifikasi'), 'menunggu_pembayaran', array('admin')),
    'kirim'           => array(array('diproses'), 'dikirim', array('operator', 'admin')),
    'selesai'         => array(array('dikirim'), 'selesai', array('customer', 'operator', 'admin')),
    'batal_pelanggan' => array(array('menunggu_pembayaran'), 'dibatalkan', array('customer')),
    'batal_admin'     => array(array('menunggu_pembayaran', 'menunggu_verifikasi', 'diproses'), 'dibatalkan', array('admin')),
);
```

`Alur_pesanan::_pindah()` adalah satu-satunya tempat status berubah:
1. Status dikunci dengan `FOR UPDATE`.
2. Transisi dan peran pelaku diperiksa.
3. Status diubah, lalu **riwayat dicatat di transaksi yang sama**. Kalau ada yang gagal, keduanya di-rollback bersama.

Tabel yang sama juga dipakai view (`Alur_pesanan::boleh()`) untuk menentukan tombol mana yang tampil.

| Langkah | Pelaku | Efek lain |
|---|---|---|
| Checkout | pelanggan | stok langsung dipesan, keranjang dikosongkan, kode `SEyymmdd-0001` |
| Unggah bukti | pelanggan | file disimpan di `storage/bukti/` dengan nama acak |
| Terima / tolak | admin | diterima → `produk.terjual` bertambah; ditolak → alasan tampil di halaman pelanggan |
| Kirim | staf gudang / admin | nomor resi divalidasi (6–30 karakter) |
| Selesai | pelanggan / petugas | — |
| Batal | pelanggan (belum bayar) / admin | stok dikembalikan; bila sudah diproses, `terjual` dikurangi |

**Checkout dijaga tiga lapis**:
1. Tombol Checkout di keranjang dinonaktifkan dengan penjelasan.
2. `GET /checkout` dialihkan ke keranjang.
3. `Alur_pesanan::checkout()` memeriksa ulang di dalam transaksi: rekening tersedia, kurir valid, produk aktif, stok cukup, harga sama.

**Bukti transfer bersifat privat**: folder `storage/` ditolak `.htaccess` (akses langsung → 403). File hanya dikirim lewat controller setelah memastikan peminta adalah pemilik pesanan atau admin.

## Bagian 6. Pengaturan, laporan, dan panel

- **Pengaturan toko**: ongkir tetap, batas gratis ongkir, rekening (satu per baris, `Bank | Nomor | Atas nama`), instruksi pembayaran, kurir, kontak, dan promo. Validasi rekening menyebut **baris** yang salah. Checkout tertutup selama belum ada rekening dan kurir.
- **Laporan**: omzet 14 hari berdasarkan tanggal pembayaran diterima (grafik batang CSS tanpa library), produk terlaris dari pesanan yang dibayar, dan jumlah pesanan per status.
- **Panel**: sidebar yang menunya menyesuaikan peran, badge jumlah pesanan yang perlu dikirim dan bukti yang perlu diperiksa, serta menu lipat di HP.

## Hasil pengujian

Pengujian dijalankan otomatis dengan Playwright (browser Edge) terhadap aplikasi di XAMPP, lalu isi tabel dicek langsung di MariaDB. **46 dari 46 pemeriksaan lulus**, ditambah crawl 52 URL per peran dengan status yang sesuai (200/403/404). Beberapa di antaranya:

| Skenario | Hasil |
|---|---|
| Tamu menambah ke keranjang lalu masuk | isi keranjang pindah ke akun |
| Kategori: nama pendek & slug terpakai | ditolak per kolom |
| Kategori "Kapal" dinonaktifkan | detail produk & halaman kategori 404, hilang dari pencarian, `produk.aktif` tetap 1 |
| Hapus kategori berisi produk | ditolak |
| Tambah produk: skala salah, harga coret lebih rendah, deskripsi pendek | ditolak per kolom |
| Tambah produk dengan foto | tersimpan dan langsung tampil di toko |
| Hapus produk yang pernah dipesan / produk baru | dinonaktifkan / terhapus beserta fotonya |
| Rekening dengan baris salah | "Baris 2 rekening harus berformat …" |
| Rekening dikosongkan | keranjang menutup checkout, `GET /checkout` dialihkan |
| Admin menaikkan harga Vespa yang ada di keranjang Raka | harga lama dicoret, checkout ditahan, `POST /checkout` buatan ditolak, setelah disetujui checkout berhasil |
| Alamat: data salah, tambah, jadikan utama, hapus | pesan per kolom, tepat satu alamat utama |
| Checkout | alamat utama terpilih, stok berkurang, keranjang kosong |
| Bukti → verifikasi → resi → diterima | status berpindah, riwayat 5 langkah dengan pelaku |
| Admin menolak bukti | pesanan kembali menunggu pembayaran |
| Staf gudang membuka pesanan belum dibayar | 404 |
| Hapus pelanggan yang punya pesanan | ditolak |

### Screenshot

| | |
|---|---|
| Beranda (etalase = produk unggulan)<br>![](screenshots/s10-01-beranda.png) | Keranjang tamu<br>![](screenshots/s10-02-keranjang-tamu.png) |
| Dashboard admin<br>![](screenshots/s10-03-panel-dashboard-admin.png) | Daftar kategori<br>![](screenshots/s10-04-kategori-daftar.png) |
| Validasi kategori<br>![](screenshots/s10-05-kategori-validasi.png) | Kategori dinonaktifkan<br>![](screenshots/s10-06-kategori-nonaktif.png) |
| Daftar produk<br>![](screenshots/s10-07-produk-daftar.png) | Validasi produk<br>![](screenshots/s10-08-produk-validasi.png) |
| Tambah produk + foto<br>![](screenshots/s10-09-produk-form-upload.png) | Produk tersimpan<br>![](screenshots/s10-10-produk-tersimpan.png) |
| Produk baru di toko<br>![](screenshots/s10-11-toko-kategori-baru.png) | Hapus produk yang pernah dipesan<br>![](screenshots/s10-12-produk-hapus-nonaktif.png) |
| Pengaturan toko<br>![](screenshots/s10-13-pengaturan.png) | Validasi rekening<br>![](screenshots/s10-14-pengaturan-validasi.png) |
| Harga berubah di keranjang<br>![](screenshots/s10-15-keranjang-harga-berubah.png) | Buku alamat<br>![](screenshots/s10-16-buku-alamat.png) |
| Validasi alamat<br>![](screenshots/s10-17-alamat-validasi.png) | Alamat utama diganti<br>![](screenshots/s10-18-buku-alamat-utama.png) |
| Checkout<br>![](screenshots/s10-19-checkout.png) | Pesanan dibuat<br>![](screenshots/s10-20-pesanan-dibuat.png) |
| Verifikasi pembayaran<br>![](screenshots/s10-21-verifikasi-pembayaran.png) | Dashboard staf gudang<br>![](screenshots/s10-22-panel-gudang.png) |
| Antrean pengiriman<br>![](screenshots/s10-23-antrean-gudang.png) | Input resi<br>![](screenshots/s10-24-gudang-kirim.png) |
| Pesanan selesai + linimasa<br>![](screenshots/s10-25-pesanan-selesai-linimasa.png) | Pesanan saya<br>![](screenshots/s10-26-pesanan-saya.png) |
| Riwayat dengan pelaku (panel)<br>![](screenshots/s10-27-panel-riwayat-pelaku.png) | Semua pesanan (admin)<br>![](screenshots/s10-28-panel-pesanan-admin.png) |
| Laporan<br>![](screenshots/s10-29-laporan.png) | Riwayat masuk<br>![](screenshots/s10-30-riwayat-masuk.png) |
| Mobile: beranda<br>![](screenshots/s10-31-mobile-beranda.png) | Mobile: menu panel<br>![](screenshots/s10-32-mobile-panel-menu.png) |
| Mobile: pesanan di panel<br>![](screenshots/s10-33-mobile-panel-pesanan.png) | Mobile: pesanan pelanggan<br>![](screenshots/s10-34-mobile-pesanan.png) |
| phpMyAdmin: tabel<br>![](screenshots/s10-35-phpmyadmin-tabel.png) | phpMyAdmin: riwayat status<br>![](screenshots/s10-36-phpmyadmin-riwayat.png) |

## Kendala dan catatan

| Kendala / catatan | Penyebab | Solusi |
|---|---|---|
| Halaman kategori menampilkan *Undefined property `ket`* | Data kategori Tugas 8 memakai `ket`, tabel baru memakai `deskripsi` | Controller membaca `deskripsi` |
| (Catatan dari Tugas 9) aturan validasi berisi regex | String aturan CI3 dipecah dengan `\|` | Aturan berisi regex selalu ditulis sebagai array |
| (Catatan) dua controller bernama sama: `Produk` dan `panel/Produk` | Dua controller bernama sama di folder berbeda | Aman di CI3 karena hanya satu controller dimuat per request; nama library dibedakan dari controller (`Keranjang_toko`, `Alur_pesanan`) |
| `show_404()` tidak memakai halaman 404 ShopEase | `show_404()` tidak melewati `404_override` | `MY_Controller::tidak_ada()` menampilkan view 404 sendiri |

## Kesimpulan

- **CRUD** kategori, produk, alamat, dan pengaturan memakai pola yang sama: aturan validasi di model, satu method form untuk tambah & ubah, aksi yang mengubah data hanya lewat POST + CSRF, dan penghapusan yang memperhatikan relasi (tolak, nonaktifkan, atau wariskan).
- Memindahkan katalog ke database tidak mengubah view toko, karena `Katalog_model` tetap mengembalikan bentuk data yang sama dengan Tugas 8.
- Menyimpan harga di keranjang lalu memeriksanya lagi di dalam transaksi menutup celah perubahan harga antara keranjang dan tombol **Buat pesanan**.
- Karena semua perubahan status lewat satu fungsi dengan tabel transisi yang juga memuat peran, riwayat lengkap dan pembatasan per peran otomatis berlaku untuk pelanggan, admin, dan staf gudang.
- Pembatasan per peran berlaku juga untuk akses langsung lewat URL: staf gudang mendapat 404 untuk pesanan yang belum dibayar, bukan sekadar disembunyikan dari daftar.
