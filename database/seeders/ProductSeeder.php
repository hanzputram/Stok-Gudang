<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all()->keyBy('name');

        $products = [
            // Elektronik
            [
                'category_name' => 'Elektronik',
                'name' => 'Laptop ASUS ExpertBook B1400',
                'sku' => 'ELK-LP-001',
                'description' => 'ASUS ExpertBook B1400, Core i5, RAM 8GB, SSD 512GB, Screen 14" FHD. Sangat cocok untuk keperluan kantor.',
                'stock' => 15,
                'min_stock' => 5,
                'price' => 10500000.00,
                'location' => 'Rak A-01, Lantai 2',
            ],
            [
                'category_name' => 'Elektronik',
                'name' => 'Monitor Dell SE2422H 24" FHD',
                'sku' => 'ELK-MN-002',
                'description' => 'Dell 24 Inch Monitor SE2422H - Full HD 1080p, 75Hz, VA Panel, HDMI & VGA port.',
                'stock' => 8,
                'min_stock' => 3,
                'price' => 1650000.00,
                'location' => 'Rak A-02, Lantai 2',
            ],
            [
                'category_name' => 'Elektronik',
                'name' => 'Keyboard Logitech K120 USB',
                'sku' => 'ELK-KB-003',
                'description' => 'Keyboard kabel Logitech K120 dengan layout full-size standar dan splash-resistant.',
                'stock' => 25,
                'min_stock' => 10,
                'price' => 125000.00,
                'location' => 'Rak A-03, Lantai 2',
            ],
            [
                'category_name' => 'Elektronik',
                'name' => 'Printer Epson L3210 EcoTank',
                'sku' => 'ELK-PR-004',
                'description' => 'Printer multifungsi print, scan, copy dengan sistem tangki tinta hemat biaya.',
                'stock' => 2, // low stock (min_stock is 3)
                'min_stock' => 3,
                'price' => 2400000.00,
                'location' => 'Rak A-04, Lantai 2',
            ],

            // Alat Tulis Kantor
            [
                'category_name' => 'Alat Tulis Kantor',
                'name' => 'Kertas Sinar Dunia A4 80gr',
                'sku' => 'ATK-KR-001',
                'description' => 'Kertas HVS merek SIDU ukuran A4 dengan berat 80 gram per box (isi 5 rim).',
                'stock' => 45,
                'min_stock' => 15,
                'price' => 260000.00,
                'location' => 'Rak B-01, Lantai 1',
            ],
            [
                'category_name' => 'Alat Tulis Kantor',
                'name' => 'Bolpoin Pilot Ballliner Hitam',
                'sku' => 'ATK-PL-002',
                'description' => 'Pena rollerball tinta cair warna hitam, ukuran mata pena 0.8mm (harga per pak isi 12).',
                'stock' => 12,
                'min_stock' => 5,
                'price' => 180000.00,
                'location' => 'Rak B-02, Lantai 1',
            ],
            [
                'category_name' => 'Alat Tulis Kantor',
                'name' => 'Ordner Bindex 717 Kwitansi',
                'sku' => 'ATK-OD-003',
                'description' => 'Map arsip tebal ukuran kwitansi / f4 dengan mekanisme besi penjepit.',
                'stock' => 0, // out of stock!
                'min_stock' => 8,
                'price' => 22000.00,
                'location' => 'Rak B-03, Lantai 1',
            ],

            // Bahan Baku
            [
                'category_name' => 'Bahan Baku',
                'name' => 'Biji Plastik PP Hitam Grade A',
                'sku' => 'RAW-PL-001',
                'description' => 'Biji plastik Polypropylene recycle warna hitam kualitas premium untuk molding cetakan.',
                'stock' => 1200,
                'min_stock' => 500,
                'price' => 14500.00, // Harga per kg
                'location' => 'Sektor C-1, Gudang Utama',
            ],
            [
                'category_name' => 'Bahan Baku',
                'name' => 'Plat Besi Lembaran 1.2mm x 4x8',
                'sku' => 'RAW-ST-002',
                'description' => 'Plat besi SPCC tebal nominal 1.2 mm ukuran standar lembaran 4 x 8 kaki.',
                'stock' => 80,
                'min_stock' => 20,
                'price' => 380000.00,
                'location' => 'Sektor C-4, Gudang Logam',
            ],

            // Peralatan & Perkakas
            [
                'category_name' => 'Peralatan & Perkakas',
                'name' => 'Helm Proyek Krisbow Safety',
                'sku' => 'TLS-HL-001',
                'description' => 'Helm pelindung kepala warna kuning dengan tali dagu elastis bersertifikat SNI.',
                'stock' => 30,
                'min_stock' => 10,
                'price' => 65000.00,
                'location' => 'Rak D-01, Sektor APD',
            ],
            [
                'category_name' => 'Peralatan & Perkakas',
                'name' => 'Mesin Bor Tangan Bosch GSB 550',
                'sku' => 'TLS-DR-002',
                'description' => 'Impact drill / bor beton bolak-balik berdaya 550 Watt lengkap dengan kotak penyimpanan.',
                'stock' => 4, // low stock
                'min_stock' => 5,
                'price' => 780000.00,
                'location' => 'Rak D-02, Sektor Alat',
            ],

            // Kemasan
            [
                'category_name' => 'Kemasan & Packaging',
                'name' => 'Kardus Box Polos 30x20x15 Single Wall',
                'sku' => 'PKG-BX-001',
                'description' => 'Kardus packing ukuran medium tebal single wall tipe corrugated flute B (isi per ikat 50 pcs).',
                'stock' => 350,
                'min_stock' => 100,
                'price' => 2800.00,
                'location' => 'Rak E-01, Gudang Packing',
            ],
            [
                'category_name' => 'Kemasan & Packaging',
                'name' => 'Lakban Daimaru Cokelat 2 Inch 90Y',
                'sku' => 'PKG-TP-002',
                'description' => 'Pita perekat OPP Daimaru warna cokelat lebar 2 inch atau 48mm, panjang 90 yard.',
                'stock' => 180,
                'min_stock' => 50,
                'price' => 11500.00,
                'location' => 'Rak E-02, Gudang Packing',
            ]
        ];

        foreach ($products as $prod) {
            $category = $categories[$prod['category_name']];

            $product = Product::create([
                'category_id' => $category->id,
                'name' => $prod['name'],
                'sku' => $prod['sku'],
                'description' => $prod['description'],
                'stock' => $prod['stock'],
                'min_stock' => $prod['min_stock'],
                'price' => $prod['price'],
                'location' => $prod['location'],
            ]);

            // Create initial stock movement logs
            if ($product->stock > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => 1, // Admin user id
                    'type' => 'in',
                    'quantity' => $product->stock,
                    'stock_before' => 0,
                    'stock_after' => $product->stock,
                    'note' => 'Stok Awal Terdaftar',
                ]);
            }
        }
    }
}
