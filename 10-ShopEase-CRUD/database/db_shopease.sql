-- =========================================================
-- Tugas 10 - ShopEase: CRUD dengan CodeIgniter 3
-- Database: db_shopease (lanjutan Tugas 9; tabel users, login_attempts,
-- remember_tokens tetap sama sehingga aplikasi Tugas 9 tetap berjalan)
-- Import lewat phpMyAdmin (tab Import) atau:  mysql -u root < db_shopease.sql
-- Password semua akun contoh: shopease123
-- =========================================================
DROP DATABASE IF EXISTS db_shopease;
CREATE DATABASE db_shopease CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_shopease;

-- ---------- dari Tugas 9 ----------
CREATE TABLE users (
    id_user        INT AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(100) NOT NULL,
    email          VARCHAR(100) NOT NULL UNIQUE,
    password       VARCHAR(255) NOT NULL,
    role           ENUM('customer','admin','operator') NOT NULL DEFAULT 'customer',
    phone          VARCHAR(20),
    address        TEXT,
    last_login_at  DATETIME NULL,
    created_at     DATETIME NULL,
    updated_at     DATETIME NULL
) ENGINE=InnoDB;

CREATE TABLE login_attempts (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    email       VARCHAR(100) NOT NULL,
    ip_address  VARCHAR(45)  NOT NULL,
    berhasil    TINYINT(1)   NOT NULL,
    user_agent  VARCHAR(255) NULL,
    created_at  DATETIME     NOT NULL,
    INDEX idx_email_ip_waktu (email, ip_address, created_at)
) ENGINE=InnoDB;

CREATE TABLE remember_tokens (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    id_user         INT          NOT NULL,
    selector        CHAR(24)     NOT NULL UNIQUE,
    validator_hash  CHAR(64)     NOT NULL,
    expires_at      DATETIME     NOT NULL,
    created_at      DATETIME     NOT NULL,
    CONSTRAINT fk_token_user FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- baru di Tugas 10 ----------
-- Kategori. aktif = 0 menyembunyikan semua produknya dari toko tanpa mengubah status produk.
CREATE TABLE kategori (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(60)  NOT NULL,
    slug        VARCHAR(70)  NOT NULL UNIQUE,
    ikon        VARCHAR(16)  NOT NULL DEFAULT '📦',
    deskripsi   VARCHAR(160) NULL,
    aktif       TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  DATETIME     NOT NULL,
    updated_at  DATETIME     NULL
) ENGINE=InnoDB;

CREATE TABLE produk (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id  INT           NOT NULL,
    nama         VARCHAR(100)  NOT NULL,
    slug         VARCHAR(120)  NOT NULL UNIQUE,
    skala        VARCHAR(10)   NOT NULL,
    bahan        VARCHAR(60)   NOT NULL,
    harga        INT UNSIGNED  NOT NULL,
    harga_coret  INT UNSIGNED  NULL,                -- harga sebelum diskon (promo), NULL = tidak promo
    stok         INT UNSIGNED  NOT NULL DEFAULT 0,
    terjual      INT UNSIGNED  NOT NULL DEFAULT 0,
    deskripsi    TEXT          NOT NULL,
    gambar       VARCHAR(120)  NOT NULL DEFAULT 'default.png',
    aktif        TINYINT(1)    NOT NULL DEFAULT 1,
    unggulan     TINYINT(1)    NOT NULL DEFAULT 0,  -- tampil di etalase utama beranda
    created_at   DATETIME      NOT NULL,
    updated_at   DATETIME      NULL,
    CONSTRAINT fk_produk_kategori FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Keranjang pelanggan. harga = harga produk saat dimasukkan, untuk mendeteksi perubahan harga.
CREATE TABLE keranjang (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT          NOT NULL,
    produk_id   INT          NOT NULL,
    qty         SMALLINT UNSIGNED NOT NULL,
    harga       INT UNSIGNED NOT NULL,
    created_at  DATETIME     NOT NULL,
    UNIQUE KEY uq_keranjang (user_id, produk_id),
    CONSTRAINT fk_keranjang_user   FOREIGN KEY (user_id)   REFERENCES users(id_user) ON DELETE CASCADE,
    CONSTRAINT fk_keranjang_produk FOREIGN KEY (produk_id) REFERENCES produk(id)     ON DELETE CASCADE
) ENGINE=InnoDB;

-- Buku alamat. Setiap pelanggan yang punya alamat selalu punya tepat satu alamat utama.
CREATE TABLE alamat (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT          NOT NULL,
    label       VARCHAR(30)  NOT NULL,
    penerima    VARCHAR(100) NOT NULL,
    telepon     VARCHAR(20)  NOT NULL,
    alamat      VARCHAR(255) NOT NULL,
    kota        VARCHAR(60)  NOT NULL,
    kode_pos    CHAR(5)      NOT NULL,
    utama       TINYINT(1)   NOT NULL DEFAULT 0,
    created_at  DATETIME     NOT NULL,
    updated_at  DATETIME     NULL,
    CONSTRAINT fk_alamat_user FOREIGN KEY (user_id) REFERENCES users(id_user) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Pesanan menyimpan SALINAN alamat dan nama/harga produk, jadi mengubah atau menghapus
-- alamat/produk tidak mengubah pesanan lama.
CREATE TABLE pesanan (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    kode          VARCHAR(20)  NOT NULL UNIQUE,
    user_id       INT          NOT NULL,
    status        ENUM('menunggu_pembayaran','menunggu_verifikasi','diproses','dikirim','selesai','dibatalkan') NOT NULL,
    penerima      VARCHAR(100) NOT NULL,
    telepon       VARCHAR(20)  NOT NULL,
    alamat_kirim  VARCHAR(400) NOT NULL,
    kurir         VARCHAR(40)  NOT NULL,
    resi          VARCHAR(40)  NULL,
    subtotal      INT UNSIGNED NOT NULL,
    ongkir        INT UNSIGNED NOT NULL,
    total         INT UNSIGNED NOT NULL,
    catatan       VARCHAR(255) NULL,
    created_at    DATETIME     NOT NULL,
    updated_at    DATETIME     NULL,
    CONSTRAINT fk_pesanan_user FOREIGN KEY (user_id) REFERENCES users(id_user) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE pesanan_item (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id   INT          NOT NULL,
    produk_id    INT          NULL,
    nama_produk  VARCHAR(100) NOT NULL,
    harga        INT UNSIGNED NOT NULL,
    qty          SMALLINT UNSIGNED NOT NULL,
    subtotal     INT UNSIGNED NOT NULL,
    CONSTRAINT fk_item_pesanan FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
    CONSTRAINT fk_item_produk  FOREIGN KEY (produk_id)  REFERENCES produk(id)  ON DELETE SET NULL
) ENGINE=InnoDB;

-- Konfirmasi pembayaran manual. Satu pesanan bisa punya beberapa (bukti ditolak lalu diunggah ulang).
CREATE TABLE pembayaran (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id         INT          NOT NULL,
    bank_tujuan        VARCHAR(60)  NOT NULL,
    nama_pengirim      VARCHAR(100) NOT NULL,
    jumlah             INT UNSIGNED NOT NULL,
    bukti              VARCHAR(120) NOT NULL,
    status             ENUM('menunggu','diterima','ditolak') NOT NULL DEFAULT 'menunggu',
    alasan             VARCHAR(255) NULL,
    diverifikasi_oleh  INT          NULL,
    diverifikasi_at    DATETIME     NULL,
    created_at         DATETIME     NOT NULL,
    CONSTRAINT fk_bayar_pesanan FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
    CONSTRAINT fk_bayar_admin   FOREIGN KEY (diverifikasi_oleh) REFERENCES users(id_user) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Linimasa status: dari, ke, oleh siapa, kapan, catatan
CREATE TABLE pesanan_riwayat (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id  INT          NOT NULL,
    dari        VARCHAR(30)  NULL,
    ke          VARCHAR(30)  NOT NULL,
    oleh        INT          NULL,
    catatan     VARCHAR(255) NULL,
    created_at  DATETIME     NOT NULL,
    INDEX idx_riwayat_pesanan (pesanan_id, created_at),
    CONSTRAINT fk_riwayat_pesanan FOREIGN KEY (pesanan_id) REFERENCES pesanan(id)   ON DELETE CASCADE,
    CONSTRAINT fk_riwayat_user    FOREIGN KEY (oleh)       REFERENCES users(id_user) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Pengaturan toko dalam bentuk kunci-nilai (menambah pengaturan baru tidak perlu ALTER TABLE)
CREATE TABLE pengaturan (
    kunci       VARCHAR(40) PRIMARY KEY,
    nilai       TEXT        NULL,
    updated_at  DATETIME    NULL
) ENGINE=InnoDB;

-- ===================== DATA CONTOH =====================

INSERT INTO users (name, email, password, role, phone, address, created_at, updated_at) VALUES
('Sri Rahayu', 'admin@shopease.test', '$2y$12$GrsbGf/M93yx5HRQvrNByOIC4FRdCtMw08ELCnEXADW69MC9JKtGa', 'admin', '081200000001', 'Bantul, DI Yogyakarta', '2026-09-01 08:00:00', '2026-09-01 08:00:00'),
('Bayu Pratama', 'gudang@shopease.test', '$2y$12$GrsbGf/M93yx5HRQvrNByOIC4FRdCtMw08ELCnEXADW69MC9JKtGa', 'operator', '081200000002', 'Bantul, DI Yogyakarta', '2026-09-01 08:05:00', '2026-09-01 08:05:00'),
('Raka Aditama', 'raka@shopease.test', '$2y$12$GrsbGf/M93yx5HRQvrNByOIC4FRdCtMw08ELCnEXADW69MC9JKtGa', 'customer', '081234567801', NULL, '2026-10-03 19:20:00', '2026-10-03 19:20:00'),
('Laras Wening', 'laras@shopease.test', '$2y$12$GrsbGf/M93yx5HRQvrNByOIC4FRdCtMw08ELCnEXADW69MC9JKtGa', 'customer', '081234567802', NULL, '2026-10-21 10:11:00', '2026-10-21 10:11:00'),
('Yosef Hartono', 'yosef@shopease.test', '$2y$12$GrsbGf/M93yx5HRQvrNByOIC4FRdCtMw08ELCnEXADW69MC9JKtGa', 'customer', '081234567803', NULL, '2026-11-09 21:40:00', '2026-11-09 21:40:00');

INSERT INTO kategori (nama, slug, ikon, deskripsi, aktif, created_at) VALUES
('Kereta api', 'kereta', '🚂', 'Lokomotif, gerbong, dan trem skala HO', 1, '2026-09-01 09:00:00'),
('Kendaraan darat', 'darat', '🚗', 'Mobil, motor, dan bus diecast', 1, '2026-09-01 09:00:00'),
('Pesawat & helikopter', 'udara', '✈️', 'Replika maskapai dan helikopter', 1, '2026-09-01 09:00:00'),
('Kapal', 'laut', '⛵', 'Kapal layar kayu hingga kapal pesiar', 1, '2026-09-01 09:00:00'),
('Kendaraan tradisional', 'tradisional', '🛺', 'Becak, ontel, dan kendaraan desa', 1, '2026-09-01 09:00:00');

INSERT INTO produk (kategori_id, nama, slug, skala, bahan, harga, harga_coret, stok, terjual, deskripsi, gambar, aktif, unggulan, created_at) VALUES
(1, 'Lokomotif Uap C28', 'lokomotif-uap', '1:87', 'Logam cor & plastik ABS', 365000, 425000, 6, 41, 'Replika lokomotif uap dengan detail cerobong, roda penggerak, dan tender batu bara. Kompatibel dengan rel skala HO.', 'lokomotif-uap.png', 1, 1, '2026-10-02 09:00:00'),
(1, 'Rangkaian Kereta Eksekutif', 'kereta-argo', '1:87', 'Plastik ABS', 580000, 680000, 4, 23, 'Satu lokomotif dan tiga gerbong eksekutif dengan interior kursi. Bisa disambung dengan rangkaian lain.', 'kereta-argo.png', 1, 0, '2026-11-14 09:00:00'),
(1, 'Trem Batavia 1920', 'trem-klasik', '1:76', 'Resin', 265000, 310000, 9, 12, 'Trem listrik bergaya awal abad ke-20 lengkap dengan pantograf dan papan rute.', 'trem-klasik.png', 1, 0, '2026-11-10 09:00:00'),
(2, 'Vespa Sprint 1970', 'vespa-klasik', '1:18', 'Diecast', 200000, NULL, 15, 58, 'Skuter klasik dengan setang dan roda yang bisa diputar. Cocok untuk pajangan meja kerja.', 'vespa-klasik.png', 1, 1, '2026-09-20 09:00:00'),
(2, 'Sedan Klasik 1985', 'mobil-sedan', '1:24', 'Diecast', 300000, NULL, 7, 19, 'Sedan era 80-an dengan pintu dan kap mesin yang bisa dibuka.', 'mobil-sedan.png', 1, 0, '2026-11-05 09:00:00'),
(2, 'Bus Antarkota Double Decker', 'bus-antarkota', '1:76', 'Diecast & plastik', 275000, NULL, 10, 27, 'Bus tingkat dengan livery antarkota dan kaca jendela transparan.', 'bus-antarkota.png', 1, 0, '2026-11-17 09:00:00'),
(3, 'Pesawat Boeing 737-800', 'pesawat-jet', '1:200', 'Diecast', 250000, NULL, 12, 64, 'Replika pesawat penumpang lengkap dengan dudukan akrilik dan roda pendarat.', 'pesawat-jet.png', 1, 0, '2026-08-30 09:00:00'),
(3, 'Helikopter SAR', 'helikopter', '1:72', 'Plastik ABS', 180000, NULL, 8, 16, 'Helikopter penyelamat dengan baling-baling yang bisa diputar dan winch di sisi pintu.', 'helikopter.png', 1, 0, '2026-11-12 09:00:00'),
(4, 'Kapal Pinisi Layar Kayu', 'kapal-pinisi', '1:100', 'Kayu jati & kain', 350000, NULL, 5, 37, 'Pinisi buatan tangan perajin dengan tujuh layar kain dan lambung kayu jati.', 'kapal-pinisi.png', 1, 1, '2026-10-15 09:00:00'),
(4, 'Kapal Pesiar Nusantara', 'kapal-pesiar', '1:700', 'Resin', 520000, NULL, 3, 9, 'Kapal pesiar bertingkat dengan detail sekoci dan geladak kolam renang.', 'kapal-pesiar.png', 1, 0, '2026-11-18 09:00:00'),
(2, 'Mobil Balap Formula', 'mobil-balap', '1:43', 'Diecast', 150000, NULL, 20, 45, 'Mobil balap kursi tunggal dengan sayap depan-belakang dan ban slick karet.', 'mobil-balap.png', 1, 0, '2026-10-28 09:00:00'),
(5, 'Becak Jogja', 'becak-jogja', '1:12', 'Kayu & logam', 95000, NULL, 25, 72, 'Becak kayuh khas Yogyakarta dengan tenda lipat dan lukisan di sisi bodi.', 'becak-jogja.png', 1, 1, '2026-09-10 09:00:00'),
(5, 'Sepeda Ontel', 'sepeda-ontel', '1:10', 'Logam', 125000, NULL, 14, 33, 'Sepeda ontel lengkap dengan boncengan, lampu depan, dan rantai yang bisa berputar.', 'sepeda-ontel.png', 1, 0, '2026-10-05 09:00:00'),
(5, 'Traktor Sawah', 'traktor-sawah', '1:32', 'Diecast', 140000, NULL, 11, 8, 'Traktor tangan untuk membajak sawah, lengkap dengan bajak yang bisa dilepas.', 'traktor-sawah.png', 1, 0, '2026-11-08 09:00:00');

INSERT INTO alamat (user_id, label, penerima, telepon, alamat, kota, kode_pos, utama, created_at) VALUES
(3, 'Rumah', 'Raka Aditama', '081234567801', 'Jl. Pandanaran No. 12', 'Semarang', '50134', 1, '2026-10-03 19:30:00'),
(3, 'Kantor', 'Raka Aditama', '081234567801', 'Gedung Graha Pena Lt. 5, Jl. Pemuda 145', 'Semarang', '50132', 0, '2026-10-20 08:10:00'),
(4, 'Rumah', 'Laras Wening', '081234567802', 'Jl. Dago No. 45', 'Bandung', '40135', 1, '2026-10-21 10:20:00'),
(5, 'Kos', 'Yosef Hartono', '081234567803', 'Jl. Kertajaya Indah VII/21', 'Surabaya', '60116', 1, '2026-11-09 21:50:00');

INSERT INTO pesanan (kode, user_id, status, penerima, telepon, alamat_kirim, kurir, resi, subtotal, ongkir, total, catatan, created_at, updated_at) VALUES
('SE261103-0001', 3, 'selesai', 'Raka Aditama', '081234567801', 'Jl. Pandanaran No. 12, Semarang 50134', 'JNE', '0102 8811 2345', 345000, 0, 345000, NULL, '2026-11-03 20:15:00', '2026-11-07 13:40:00'),
('SE261110-0002', 4, 'selesai', 'Laras Wening', '081234567802', 'Jl. Dago No. 45, Bandung 40135', 'SiCepat', '0045 8912 7733', 350000, 0, 350000, NULL, '2026-11-10 11:05:00', '2026-11-14 17:05:00'),
('SE261112-0003', 4, 'dibatalkan', 'Laras Wening', '081234567802', 'Jl. Dago No. 45, Bandung 40135', 'JNE', NULL, 125000, 15000, 140000, NULL, '2026-11-12 08:40:00', '2026-11-12 19:00:00'),
('SE261118-0004', 3, 'dikirim', 'Raka Aditama', '081234567801', 'Gedung Graha Pena Lt. 5, Jl. Pemuda 145, Semarang 50132', 'J&T Express', 'JP7781 2203 456', 515000, 0, 515000, NULL, '2026-11-18 09:20:00', '2026-11-20 14:10:00'),
('SE261122-0005', 5, 'diproses', 'Yosef Hartono', '081234567803', 'Jl. Kertajaya Indah VII/21, Surabaya 60116', 'Pos Indonesia', NULL, 380000, 0, 380000, NULL, '2026-11-22 19:45:00', '2026-11-23 09:15:00'),
('SE261124-0006', 4, 'menunggu_verifikasi', 'Laras Wening', '081234567802', 'Jl. Dago No. 45, Bandung 40135', 'JNE', NULL, 455000, 0, 455000, NULL, '2026-11-24 14:10:00', '2026-11-25 09:40:00'),
('SE261125-0007', 5, 'menunggu_pembayaran', 'Yosef Hartono', '081234567803', 'Jl. Kertajaya Indah VII/21, Surabaya 60116', 'SiCepat', NULL, 275000, 15000, 290000, NULL, '2026-11-25 07:55:00', '2026-11-26 10:05:00'),
('SE261126-0008', 3, 'menunggu_pembayaran', 'Raka Aditama', '081234567801', 'Jl. Pandanaran No. 12, Semarang 50134', 'JNE', NULL, 265000, 15000, 280000, NULL, '2026-11-26 21:30:00', '2026-11-26 21:30:00');

INSERT INTO pesanan_item (pesanan_id, produk_id, nama_produk, harga, qty, subtotal) VALUES
(1, 7, 'Pesawat Boeing 737-800', 250000, 1, 250000),
(1, 12, 'Becak Jogja', 95000, 1, 95000),
(2, 9, 'Kapal Pinisi Layar Kayu', 350000, 1, 350000),
(3, 13, 'Sepeda Ontel', 125000, 1, 125000),
(4, 1, 'Lokomotif Uap C28', 365000, 1, 365000),
(4, 11, 'Mobil Balap Formula', 150000, 1, 150000),
(5, 4, 'Vespa Sprint 1970', 200000, 1, 200000),
(5, 8, 'Helikopter SAR', 180000, 1, 180000),
(6, 3, 'Trem Batavia 1920', 265000, 1, 265000),
(6, 12, 'Becak Jogja', 95000, 2, 190000),
(7, 6, 'Bus Antarkota Double Decker', 275000, 1, 275000),
(8, 14, 'Traktor Sawah', 140000, 1, 140000),
(8, 13, 'Sepeda Ontel', 125000, 1, 125000);

INSERT INTO pembayaran (pesanan_id, bank_tujuan, nama_pengirim, jumlah, bukti, status, alasan, diverifikasi_oleh, diverifikasi_at, created_at) VALUES
(1, 'BNI', 'Raka Aditama', 345000, 'contoh-bukti-1.png', 'diterima', NULL, 1, '2026-11-04 09:10:00', '2026-11-03 21:02:00'),
(2, 'BCA', 'Laras Wening', 350000, 'contoh-bukti-2.png', 'diterima', NULL, 1, '2026-11-10 16:00:00', '2026-11-10 12:30:00'),
(4, 'BNI', 'Raka Aditama', 515000, 'contoh-bukti-3.png', 'diterima', NULL, 1, '2026-11-19 08:45:00', '2026-11-18 10:05:00'),
(5, 'BCA', 'Yosef Hartono', 380000, 'contoh-bukti-4.png', 'diterima', NULL, 1, '2026-11-23 09:15:00', '2026-11-22 20:30:00'),
(6, 'BNI', 'Laras Wening', 455000, 'contoh-bukti-5.png', 'menunggu', NULL, NULL, NULL, '2026-11-25 09:40:00'),
(7, 'BCA', 'Yosef H', 100000, 'contoh-bukti-6.png', 'ditolak', 'Nominal transfer Rp100.000, kurang dari total pesanan.', 1, '2026-11-26 10:05:00', '2026-11-25 08:30:00');

INSERT INTO pesanan_riwayat (pesanan_id, dari, ke, oleh, catatan, created_at) VALUES
(1, NULL, 'menunggu_pembayaran', 3, NULL, '2026-11-03 20:15:00'),
(1, 'menunggu_pembayaran', 'menunggu_verifikasi', 3, 'Transfer BNI a.n. Raka Aditama', '2026-11-03 21:02:00'),
(1, 'menunggu_verifikasi', 'diproses', 1, 'Pembayaran diterima', '2026-11-04 09:10:00'),
(1, 'diproses', 'dikirim', 2, 'JNE 0102 8811 2345', '2026-11-04 15:30:00'),
(1, 'dikirim', 'selesai', 3, 'Barang diterima', '2026-11-07 13:40:00'),
(2, NULL, 'menunggu_pembayaran', 4, NULL, '2026-11-10 11:05:00'),
(2, 'menunggu_pembayaran', 'menunggu_verifikasi', 4, 'Transfer BCA a.n. Laras Wening', '2026-11-10 12:30:00'),
(2, 'menunggu_verifikasi', 'diproses', 1, 'Pembayaran diterima', '2026-11-10 16:00:00'),
(2, 'diproses', 'dikirim', 2, 'SiCepat 0045 8912 7733', '2026-11-11 10:20:00'),
(2, 'dikirim', 'selesai', 4, 'Barang diterima', '2026-11-14 17:05:00'),
(3, NULL, 'menunggu_pembayaran', 4, NULL, '2026-11-12 08:40:00'),
(3, 'menunggu_pembayaran', 'dibatalkan', 4, 'Dibatalkan pelanggan, stok dikembalikan', '2026-11-12 19:00:00'),
(4, NULL, 'menunggu_pembayaran', 3, NULL, '2026-11-18 09:20:00'),
(4, 'menunggu_pembayaran', 'menunggu_verifikasi', 3, 'Transfer BNI a.n. Raka Aditama', '2026-11-18 10:05:00'),
(4, 'menunggu_verifikasi', 'diproses', 1, 'Pembayaran diterima', '2026-11-19 08:45:00'),
(4, 'diproses', 'dikirim', 2, 'J&T Express JP7781 2203 456', '2026-11-20 14:10:00'),
(5, NULL, 'menunggu_pembayaran', 5, NULL, '2026-11-22 19:45:00'),
(5, 'menunggu_pembayaran', 'menunggu_verifikasi', 5, 'Transfer BCA a.n. Yosef Hartono', '2026-11-22 20:30:00'),
(5, 'menunggu_verifikasi', 'diproses', 1, 'Pembayaran diterima', '2026-11-23 09:15:00'),
(6, NULL, 'menunggu_pembayaran', 4, NULL, '2026-11-24 14:10:00'),
(6, 'menunggu_pembayaran', 'menunggu_verifikasi', 4, 'Transfer BNI a.n. Laras Wening', '2026-11-25 09:40:00'),
(7, NULL, 'menunggu_pembayaran', 5, NULL, '2026-11-25 07:55:00'),
(7, 'menunggu_pembayaran', 'menunggu_verifikasi', 5, 'Transfer BCA a.n. Yosef H', '2026-11-25 08:30:00'),
(7, 'menunggu_verifikasi', 'menunggu_pembayaran', 1, 'Bukti ditolak: Nominal transfer Rp100.000, kurang dari total pesanan.', '2026-11-26 10:05:00'),
(8, NULL, 'menunggu_pembayaran', 3, NULL, '2026-11-26 21:30:00');

INSERT INTO keranjang (user_id, produk_id, qty, harga, created_at) VALUES
(3, 4, 1, 200000, '2026-11-26 22:00:00'),
(3, 10, 1, 520000, '2026-11-26 22:01:00');

INSERT INTO pengaturan (kunci, nilai, updated_at) VALUES
('ongkir', '15000', '2026-11-01 08:00:00'),
('gratis_ongkir', '300000', '2026-11-01 08:00:00'),
('rekening', 'BNI | 0123456789 | ShopEase Miniatur
BCA | 9876543210 | ShopEase Miniatur', '2026-11-01 08:00:00'),
('instruksi', 'Transfer tepat sesuai total pesanan, lalu unggah bukti transfer dari halaman pesanan. Pesanan diproses setelah pembayaran diverifikasi (maksimal 1x24 jam pada hari kerja).', '2026-11-01 08:00:00'),
('kurir', 'JNE, J&T Express, SiCepat, Pos Indonesia', '2026-11-01 08:00:00'),
('whatsapp', '0812-0000-0000', '2026-11-01 08:00:00'),
('email', 'halo@shopease.test', '2026-11-01 08:00:00'),
('jam_cs', 'Senin–Sabtu, 08.00–20.00 WIB', '2026-11-01 08:00:00'),
('alamat_toko', 'Bantul, Daerah Istimewa Yogyakarta', '2026-11-01 08:00:00'),
('promo_judul', 'Pekan Kereta Nusantara', '2026-11-01 08:00:00'),
('promo_ket', 'Miniatur kereta api pilihan dengan harga khusus.', '2026-11-01 08:00:00'),
('promo_selesai', '2026-11-30 23:59:59', '2026-11-01 08:00:00');
