<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $categories = Category::pluck('id', 'slug');

        if ($users->isEmpty() || $categories->isEmpty()) {
            return;
        }

        $products = [
            [
                'category_slug' => 'buku-modul',
                'title' => 'Buku Algoritma & Pemrograman (Edisi Terbaru)',
                'description' => 'Kondisi sangat mulus, baru dipakai 1 semester. Tidak ada coretan stabilo.',
                'price' => 65000,
                'condition' => 'like_new',
                'status' => 'available',
            ],
            [
                'category_slug' => 'elektronik-gadget',
                'title' => 'Mouse Wireless Logitech M331 Silent',
                'description' => 'Klik senyap cocok buat di perpus atau kelas. Dongle USB masih lengkap.',
                'price' => 110000,
                'condition' => 'used',
                'status' => 'available',
            ],
            [
                'category_slug' => 'perlengkapan-kos',
                'title' => 'Lampu Belajar LED Clip + USB',
                'description' => '3 mode cahaya (warm, natural, cool). Masih nyala normal.',
                'price' => 35000,
                'condition' => 'like_new',
                'status' => 'available',
            ],
            [
                'category_slug' => 'perlengkapan-kuliah',
                'title' => 'Stand Laptop Aluminium Lipat',
                'description' => 'Ringan, kokoh, dan muat masuk tas laptop 14–15 inch.',
                'price' => 55000,
                'condition' => 'used',
                'status' => 'available',
            ],
            [
                'category_slug' => 'pakaian-fashion',
                'title' => 'Jaket Windbreaker Navy Ukuran L',
                'description' => 'Baru dicuci 2 kali, resleting aman, cocok untuk naik motor pagi.',
                'price' => 85000,
                'condition' => 'like_new',
                'status' => 'available',
            ],
        ];

        foreach ($products as $index => $item) {
            Product::create([
                // Distribusi penjual secara bergantian ke user yang ada
                'user_id' => $users[$index % $users->count()]->id,
                'category_id' => $categories[$item['category_slug']] ?? $categories->first(),
                'title' => $item['title'],
                'description' => $item['description'],
                'price' => $item['price'],
                'condition' => $item['condition'],
                'status' => $item['status'],
                'image' => null,
            ]);
        }
    }
}
