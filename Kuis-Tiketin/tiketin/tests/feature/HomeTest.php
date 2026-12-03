<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class HomeTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testLandingPageTampil(): void
    {
        $result = $this->get('/');
        $result->assertStatus(200);
        $result->assertSee('Paling banyak dipesan');
    }

    public function testPencarianMenyaringAcara(): void
    {
        $this->get('/', ['q' => 'surabaya'])->assertSee('4 acara ditemukan');
    }

    public function testFilterKategori(): void
    {
        $this->get('/', ['kategori' => 'festival'])->assertSee('2 acara ditemukan');
    }

    public function testPencarianKosong(): void
    {
        $this->get('/', ['q' => 'astronot'])->assertSee('Tidak ada acara yang cocok');
    }

    public function testInputTidakValidDiabaikan(): void
    {
        $this->get('/', ['q' => ['x'], 'kategori' => 'zzz'])->assertSee('Paling banyak dipesan');
    }

    public function testKataKunciDiEscape(): void
    {
        $body = $this->get('/', ['q' => '"><script>alert(1)</script>'])->response()->getBody();
        $this->assertStringNotContainsString('<script>alert(1)', $body);
    }

    public function testTiketHabisTidakDipakaiSebagaiHargaMulai(): void
    {
        $events = array_column((new App\Models\EventModel())->upcoming(), null, 'slug');
        $this->assertSame(175000, $events['malam-senandung-kota']['price_from']);
    }
}
