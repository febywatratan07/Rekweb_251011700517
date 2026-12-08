<?php

namespace App\Services;

use InvalidArgumentException;

class ProductDebugService
{
    public function hitungHargaDiskon(float $harga, float $persenDiskon): float
    {
        if ($persenDiskon < 0 || $persenDiskon > 100) {
            throw new InvalidArgumentException('Persen diskon harus antara 0 dan 100');
        }

        return $harga - ($harga * ($persenDiskon / 100));
    }

    public function hitungTotalNilaiAset(float $harga, int $stok): float
    {
        return $harga * $stok;
    }

    public function cekStatusStok(int $stok): string
    {
        if ($stok <= 0) {
            return 'Habis';
        } elseif ($stok <= 5) {
            return 'Menipis';
        }

        return 'Tersedia';
    }
}