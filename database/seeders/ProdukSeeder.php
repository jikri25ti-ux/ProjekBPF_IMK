<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Smart TV LED 43 inch',        'Televisi',   3999000, 8],
            ['Smart TV LED 32 inch',        'Televisi',   2199000, 12],
            ['Kulkas 2 Pintu 200 L',        'Kulkas',     3150000, 5],
            ['Mesin Cuci 1 Tabung 8 kg',    'Mesin Cuci', 2750000, 6],
            ['AC Split 1 PK',               'AC',         3850000, 4],
            ['Kipas Angin Berdiri',         'Kipas',      325000,  20],
            ['Rice Cooker 1,8 L',           'Dapur',      450000,  15],
            ['Blender Kaca 1,5 L',          'Dapur',      385000,  10],
            ['Setrika Listrik',             'Rumah Tangga', 185000, 18],
            ['Dispenser Air Galon Atas',    'Rumah Tangga', 625000, 7],
            ['Speaker Bluetooth Portable',  'Audio',      275000,  25],
            ['Headphone Wireless',          'Audio',      350000,  14],
            ['Charger Fast Charging 33W',   'Aksesoris',  125000,  40],
            ['Kabel Data USB-C 1 m',        'Aksesoris',  45000,   60],
            ['Stabilizer 1000 VA',          'Aksesoris',  295000,  0], // stok habis, buat uji tampilan
        ];

        foreach ($data as [$nama, $kategori, $harga, $stok]) {
            Produk::create([
                'nama_produk' => $nama,
                'kategori'    => $kategori,
                'harga'       => $harga,
                'stok'        => $stok,
                'gambar'      => null,
            ]);
        }
    }
}
