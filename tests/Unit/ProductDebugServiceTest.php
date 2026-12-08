<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\ProductDebugService;
use InvalidArgumentException;

class ProductDebugServiceTest extends TestCase
{
    private ProductDebugService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ProductDebugService();
    }

    public function test_hitung_harga_setelah_diskon_produk(): void
    {
        $hasil = $this->service->hitungHargaDiskon(100000, 20);
        $this->assertEquals(80000, $hasil);
    }

    public function test_hitung_harga_diskon_melempar_exception_jika_persen_tidak_valid(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->service->hitungHargaDiskon(100000, 150);
    }

    public function test_hitung_total_nilai_aset_stok_produk(): void
    {
        $hasil = $this->service->hitungTotalNilaiAset(25000, 4);
        $this->assertEquals(100000, $hasil);
    }

    public function test_cek_status_stok_produk(): void
    {
        $this->assertEquals('Habis', $this->service->cekStatusStok(0));
        $this->assertEquals('Menipis', $this->service->cekStatusStok(3));
        $this->assertEquals('Tersedia', $this->service->cekStatusStok(10));
    }
}