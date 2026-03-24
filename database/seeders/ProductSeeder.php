<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Teng-Teng Kacang Original PCS',
                'slug' => 'teng-teng-original-pcs',
                'description' => 'Ukuran praktis dengan tekstur renyah manis untuk camilan harian.',
                'price' => 1000,
                'stock' => 200,
                'is_po' => false,
                'image' => 'tengteng-ori-pcs.jpg',
            ],
            [
                'name' => 'Teng-Teng Kacang Original Bal 1kg 50 Pcs',
                'slug' => 'teng-teng-original-bal',
                'description' => 'Pilihan ekonomis untuk oleh-oleh, acara keluarga, dan stok toko.',
                'price' => 40000,
                'stock' => 50,
                'is_po' => false,
                'image' => 'Teng-Teng Bal (2).jpg',
            ],
            [
                'name' => 'Brondong Jagung Manis Setengah Bal 1kg',
                'slug' => 'brondong-jagung-manis-ori',
                'description' => 'Jagung manis gurih yang ringan dan cocok untuk teman santai.',
                'price' => 35000,
                'stock' => 22,
                'is_po' => false,
                'image' => 'Brondong(1).jpg',
            ],
            [
                'name' => 'Paket Favorit Karomah',
                'slug' => 'paket-bal-karomah-spesial',
                'description' => 'Paket campuran favorit untuk hampers dan kebutuhan acara.',
                'price' => 52000,
                'stock' => 0,
                'is_po' => true,
                'image' => 'hero-product.png',
            ],
        ];

        foreach ($products as $product) {
            \App\Models\Product::updateOrCreate(
                ['slug' => $product['slug']],
                $product,
            );
        }
    }
}
