<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $buyer = User::first();
        $product = Product::where('user_id', '!=', $buyer?->id)->first();

        if (! $buyer || ! $product) {
            return;
        }

        Order::create([
            'buyer_id' => $buyer->id,
            'product_id' => $product->id,
            'total_price' => $product->price,
            'note' => 'Halo, apakah masih tersedia? Bisa ketemu di kampus?',
            'status' => 'pending',
        ]);
    }
}
