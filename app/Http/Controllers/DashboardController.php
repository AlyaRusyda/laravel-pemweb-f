<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Dashboard transaksi: ringkasan sisi penjual dan sisi pembeli
    public function __invoke(Request $request)
    {
        $user = $request->user();

        // Pesanan yang masuk ke barang milik user
        $incoming = Order::whereHas('product', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        });

        $stats = [
            'available'        => $user->products()->where('status', 'available')->count(),
            'sold'             => $user->products()->where('status', 'sold')->count(),
            'pending_incoming' => (clone $incoming)->where('status', 'pending')->count(),
            'active_purchases' => $user->orders()->whereIn('status', ['pending', 'confirmed'])->count(),
            'revenue'          => (clone $incoming)->whereIn('status', ['confirmed', 'completed'])->sum('total_price'),
        ];

        $incomingOrders = (clone $incoming)
            ->with(['product', 'buyer'])
            ->orderByRaw("case when status = 'pending' then 0 else 1 end")
            ->latest()
            ->take(5)
            ->get();

        $purchases = $user->orders()
            ->with(['product.user'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'incomingOrders', 'purchases'));
    }
}
