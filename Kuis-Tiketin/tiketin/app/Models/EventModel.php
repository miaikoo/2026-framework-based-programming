<?php

namespace App\Models;

/**
 * Data contoh untuk landing page. Nama field mengikuti tabel events dan
 * ticket_categories di PRD bagian 8.1, sehingga isinya dapat diganti query database
 * tanpa banyak mengubah view. Tanggal dihitung dari hari ini agar acara tidak kedaluwarsa.
 */
class EventModel
{
    private array $events;

    public function __construct()
    {
        // ticket: [ticket_name, price, quota, reserved_qty, sold_qty]
        $rows = [
            ['malam-senandung-kota', 'Malam Senandung Kota', 'konser', 9, '19:00', '22:30', 'Gedung Cakra', 'Surabaya', 'Enam musisi lokal tampil bergantian dengan iringan orkestra kecil.', 8, [['Early Bird', 125000, 100, 0, 100], ['Regular', 175000, 300, 12, 214], ['VIP', 250000, 60, 4, 41]]],
            ['workshop-desain-antarmuka', 'Workshop Desain Antarmuka', 'seminar', 5, '09:00', '15:00', 'Ruang Temu Kolektif', 'Surabaya', 'Praktik sehari penuh merancang aplikasi, dari sketsa sampai prototipe.', 14, [['Regular', 85000, 40, 2, 27]]],
            ['festival-rasa-nusantara', 'Festival Rasa Nusantara', 'festival', 23, '10:00', '21:00', 'Lapangan Taman Timur', 'Sidoarjo', 'Puluhan dapur daerah, demo masak, dan pasar bumbu dalam satu lapangan.', 10, [['Tiket harian', 35000, 800, 20, 465], ['Terusan dua hari', 60000, 300, 5, 188]]],
            ['kelas-sains-keluarga', 'Kelas Sains Keluarga', 'pendidikan', 16, '08:30', '12:00', 'Aula Pustaka Kota', 'Malang', 'Anak dan orang tua membuat roket air serta mikroskop sederhana.', 4, [['Satu anak, satu pendamping', 70000, 80, 3, 36]]],
            ['lari-pagi-komunitas', 'Lari Pagi Komunitas 5K', 'komunitas', 12, '05:30', '09:00', 'Taman Tepi Sungai', 'Surabaya', 'Lari santai lima kilometer, sarapan bersama, terbuka untuk pemula.', 2, [['Peserta', 0, 250, 0, 143]]],
            ['pameran-cetak-dan-warna', 'Pameran Cetak dan Warna', 'festival', 30, '10:00', '18:00', 'Galeri Halaman', 'Gresik', 'Cetak saring, risograf, dan cukil kayu karya dua puluh perupa muda.', 3, [['Regular', 25000, 200, 0, 18]]],
            ['teater-rumah-di-ujung-rel', 'Teater: Rumah di Ujung Rel', 'konser', 37, '19:30', '21:30', 'Panggung Kecil', 'Malang', 'Drama satu babak tentang keluarga penjaga perlintasan kereta.', 1, [['Regular', 65000, 120, 2, 31], ['Baris depan', 95000, 30, 0, 30]]],
            ['seminar-keamanan-data', 'Seminar Keamanan Data', 'seminar', 19, '13:00', '16:30', 'Auditorium Barat', 'Surabaya', 'Cara menjaga data pribadi dan data usaha kecil dari kebocoran.', 6, [['Mahasiswa', 20000, 150, 4, 96], ['Umum', 50000, 150, 1, 54]]],
        ];

        $this->events = array_map(static function (array $r): array {
            $tickets = array_map(static fn (array $t): array => [
                'ticket_name' => $t[0],
                'price'       => $t[1],
                'quota'       => $t[2],
                'available'   => $t[2] - $t[3] - $t[4], // PRD 8.4
                'sold_qty'    => $t[4],
            ], $r[10]);
            $open = array_filter($tickets, static fn (array $t): bool => $t['available'] > 0);

            return [
                'slug'        => $r[0],
                'event_name'  => $r[1],
                'category'    => $r[2],
                'event_date'  => date('Y-m-d', strtotime("+{$r[3]} days")),
                'start_time'  => $r[4],
                'end_time'    => $r[5],
                'venue'       => $r[6],
                'address'     => $r[7],
                'description' => $r[8],
                'created_at'  => date('Y-m-d', strtotime("-{$r[9]} days")),
                'tickets'     => $tickets,
                'price_from'  => min(array_column($open ?: $tickets, 'price')),
                'sold'        => array_sum(array_column($tickets, 'sold_qty')),
            ];
        }, $rows);

        usort($this->events, static fn ($a, $b) => $a['event_date'] <=> $b['event_date']);
    }

    public function categories(): array
    {
        return [
            'seminar'    => ['name' => 'Seminar dan workshop', 'icon' => 'easel2'],
            'konser'     => ['name' => 'Konser dan pertunjukan', 'icon' => 'music-note-beamed'],
            'pendidikan' => ['name' => 'Kegiatan pendidikan', 'icon' => 'mortarboard'],
            'festival'   => ['name' => 'Festival dan pameran', 'icon' => 'palette'],
            'komunitas'  => ['name' => 'Kegiatan komunitas', 'icon' => 'people'],
        ];
    }

    public function countByCategory(): array
    {
        return array_count_values(array_column($this->events, 'category'));
    }

    public function upcoming(): array
    {
        return $this->events;
    }

    public function popular(int $limit): array
    {
        $events = $this->events;
        usort($events, static fn ($a, $b) => $b['sold'] <=> $a['sold']);

        return array_slice($events, 0, $limit);
    }

    public function latest(int $limit): array
    {
        $events = $this->events;
        usort($events, static fn ($a, $b) => $b['created_at'] <=> $a['created_at']);

        return array_slice($events, 0, $limit);
    }

    public function search(string $q, string $category): array
    {
        return array_values(array_filter($this->events, static function (array $e) use ($q, $category): bool {
            $text = $e['event_name'] . ' ' . $e['venue'] . ' ' . $e['address'] . ' ' . $e['description'];

            return ($category === '' || $e['category'] === $category)
                && ($q === '' || mb_stripos($text, $q) !== false);
        }));
    }
}
