<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Elektronik',
                'color' => 'blue',
                'description' => 'Semua jenis peralatan elektronik, gawai, komputer, komponen, dan aksesorinya.',
            ],
            [
                'name' => 'Alat Tulis Kantor',
                'color' => 'purple',
                'description' => 'Perlengkapan tulis-menulis, buku, kertas, bolpoin, dan kebutuhan kantor lainnya.',
            ],
            [
                'name' => 'Bahan Baku',
                'color' => 'green',
                'description' => 'Material mentah atau setengah jadi yang digunakan untuk proses produksi selanjutnya.',
            ],
            [
                'name' => 'Peralatan & Perkakas',
                'color' => 'yellow',
                'description' => 'Mesin ringan, palu, obeng, perkakas safety (APD), dan alat bantu operasional.',
            ],
            [
                'name' => 'Furnitur',
                'color' => 'gray',
                'description' => 'Meja, kursi, lemari arsip, rak besi penyimpanan, dan dekorasi kantor.',
            ],
            [
                'name' => 'Kemasan & Packaging',
                'color' => 'blue',
                'description' => 'Kardus, lakban, bubble wrap, plastik wrap, dan palet kayu.',
            ],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'color' => $cat['color'],
                'description' => $cat['description'],
            ]);
        }
    }
}
