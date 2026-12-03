# Kuis PBKK: Landing Page TIKETIN (CodeIgniter 4)

Landing page **TIKETIN**, platform pemesanan tiket online, dibuat dengan **CodeIgniter 4.7.6** dan **Bootstrap 5** berdasarkan PRD TIKETIN. Tahap ini hanya mencakup landing page.

> Versi siap-tempel untuk Blogspot ada di [`blogspot.html`](blogspot.html).

![Hero landing page TIKETIN](screenshots/kuis-02-hero.png)

## Dari PRD ke landing page

| Kebutuhan di PRD | Diterapkan di landing page |
|---|---|
| Homepage: hero dan pencarian acara (9.2) | Hero berbentuk tiket dengan form pencarian nama acara, kota, dan kategori |
| Homepage: kategori (1.3, 9.2) | Filter 5 jenis acara: seminar, konser, pendidikan, festival, komunitas |
| Homepage: event populer dan terbaru (9.2) | Bagian "Paling banyak dipesan" dan "Baru ditambahkan" |
| FR-016, FR-017: daftar, pencarian, filter | Disaring di server lewat `?q=` dan `?kategori=` |
| FR-023: sisa tiket (8.4) | Available = Quota − Reserved − Sold, tampil di detail acara |
| Alur pemesanan (5.1) | Bagian "Cara memesan tiket" dalam 4 langkah |
| Design system (9.1) | #123B72, #2563EB, #F59E0B, #F1F5F9, Poppins, Bootstrap 5 |
| NFR-005, NFR-006: validasi input dan XSS | Parameter diperiksa di controller, output memakai `esc()` |
| NFR-011: responsif | Diuji pada lebar 1366, 820, dan 390 piksel |

## Cara menjalankan

1. Aktifkan `extension=intl` dan `extension=zip` di `php.ini` (hapus tanda `;`). CodeIgniter 4 membutuhkan intl.
2. Pasang [Composer](https://getcomposer.org/), lalu jalankan `composer install` di folder `tiketin`.
3. Jalankan `php spark serve` dan buka `http://localhost:8080`. Database belum diperlukan.

Menjalankan test: `php vendor/bin/phpunit --no-coverage`

## Struktur

| Bagian | File |
|---|---|
| Routing | `tiketin/app/Config/Routes.php` |
| Controller | `tiketin/app/Controllers/HomeController.php` |
| Model | `tiketin/app/Models/EventModel.php` |
| View | `tiketin/app/Views/layout`, `tiketin/app/Views/home` |
| Helper | `tiketin/app/Helpers/tiketin_helper.php` |
| Gaya | `tiketin/public/assets/css/tiketin.css` |
| Test | `tiketin/tests/feature/HomeTest.php` |

## Routing, controller, model

- **Routing**: Route utama memakai URL `/`. Alamat `login` dan `register` sementara memakai satu method yang sama sampai modul autentikasi dibuat.
- **Controller**: `HomeController::index()` membaca parameter pencarian, memeriksanya, lalu mengirim data ke view.
- **Model**: Nama field mengikuti rancangan tabel `events` dan `ticket_categories` pada PRD. Saat database dibuat, isi method diganti query.

## Hasil

| | |
|---|---|
| Landing page (satu halaman penuh)<br>![](screenshots/kuis-01-landing-full.png) | Hero berbentuk tiket<br>![](screenshots/kuis-02-hero.png) |
| Kategori dan acara terpopuler<br>![](screenshots/kuis-03-acara-populer.png) | Acara terbaru<br>![](screenshots/kuis-04-acara-terbaru.png) |
| Cara memesan tiket<br>![](screenshots/kuis-05-cara-pesan.png) | Untuk penyelenggara<br>![](screenshots/kuis-06-penyelenggara.png) |
| Detail acara: harga, sisa tiket, dan tiket habis<br>![](screenshots/kuis-07-detail-acara.png) | Pencarian "surabaya"<br>![](screenshots/kuis-08-cari-surabaya.png) |
| Filter kategori festival<br>![](screenshots/kuis-09-filter-festival.png) | Pencarian tanpa hasil<br>![](screenshots/kuis-10-cari-kosong.png) |
| Halaman sementara login dan registrasi<br>![](screenshots/kuis-11-segera-hadir.png) | Tampilan tablet<br>![](screenshots/kuis-12-tablet.png) |
| Tampilan mobile<br>![](screenshots/kuis-13-mobile-landing.png) | Menu mobile<br>![](screenshots/kuis-14-mobile-menu.png) |
| Detail acara di mobile<br>![](screenshots/kuis-15-mobile-detail.png) |  |

## Batasan tahap ini

- Acara adalah data contoh di `EventModel`, belum dari MySQL. Tanggalnya dihitung dari hari ini.
- Login, registrasi, pemesanan, pembayaran, dan e-ticket belum dibuat. Tombolnya mengarah ke halaman sementara.
- Poster masih ilustrasi SVG per kategori, dan QR di hero hanya contoh.

## Kesimpulan

Landing page TIKETIN menerapkan MVC CodeIgniter 4: route mengarahkan URL, controller memeriksa input dan menyiapkan data, model menyediakan dan menyaring data acara, dan view menampilkan halaman lewat layout serta partial yang dipakai ulang. Karena view hanya menerima data dari controller, data contoh nanti dapat diganti MySQL tanpa merombak tampilan.
