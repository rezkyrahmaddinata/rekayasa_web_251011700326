<?php

namespace App\Services;

class ProductDebugService
{
    // Menghitung total harga produk
    public function hitungTotalHarga($harga, $jumlah)
    {
        return $harga * $jumlah;
    }

    // Menghitung harga setelah diskon
    public function hitungDiskon($harga, $persen)
    {
        if ($persen < 0 || $persen > 100) {
            throw new \InvalidArgumentException(
                'Persentase diskon harus antara 0 sampai 100'
            );
        }

        return $harga - ($harga * $persen / 100);
    }

    // Menghitung total nilai stok
    public function hitungTotalNilaiStok($harga, $stok)
    {
        return $harga * $stok;
    }

    // Memeriksa status stok produk
    public function cekStatusStok($stok)
    {
        return $stok > 0 ? 'Tersedia' : 'Habis';
    }
}
