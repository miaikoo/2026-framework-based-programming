<?php

function rupiah(int $amount): string
{
    return $amount === 0 ? 'Gratis' : 'Rp' . number_format($amount, 0, ',', '.');
}

function bulan_singkat(string $date): string
{
    return ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'][(int) date('n', strtotime($date)) - 1];
}

function tanggal(string $date): string
{
    $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $time = strtotime($date);

    return $hari[(int) date('w', $time)] . ', ' . date('j', $time) . ' ' . bulan_singkat($date) . ' ' . date('Y', $time);
}
