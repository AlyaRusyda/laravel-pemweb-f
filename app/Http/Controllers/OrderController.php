<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    /**
     * Riwayat pembelian: pesanan yang dibuat user sebagai pembeli.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $status = $request->query('status');

        $counts = $user->orders()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $orders = $user->orders()
            ->with(['product.category', 'product.user'])
            ->when(array_key_exists($status, Order::STATUSES), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders', 'counts', 'status'));
    }

    /**
     * Pesanan masuk: pesanan dari pembeli untuk barang milik user (sisi penjual).
     */
    public function incoming(Request $request)
    {
        $user = $request->user();
        $status = $request->query('status');

        $base = Order::whereHas('product', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        });

        $counts = (clone $base)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $orders = (clone $base)
            ->with(['product.category', 'buyer'])
            ->when(array_key_exists($status, Order::STATUSES), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderByRaw("case when status = 'pending' then 0 else 1 end")
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.incoming', compact('orders', 'counts', 'status'));
    }

    /**
     * Pembeli mengajukan pesanan. Barang TETAP tersedia sampai penjual mengonfirmasi.
     */
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'note' => 'nullable|string|max:500',
        ]);

        if ($product->user_id === $request->user()->id) {
            return back()->with('error', 'Kamu tidak bisa memesan barang jualanmu sendiri.');
        }

        if (! $product->isAvailable()) {
            return back()->with('error', 'Maaf, barang ini sudah terjual.');
        }

        $alreadyOrdered = $product->orders()
            ->where('buyer_id', $request->user()->id)
            ->where('status', 'pending')
            ->exists();

        if ($alreadyOrdered) {
            return back()->with('error', 'Kamu sudah memesan barang ini. Tunggu konfirmasi dari penjual.');
        }

        Order::create([
            'buyer_id'    => $request->user()->id,
            'product_id'  => $product->id,
            'total_price' => $product->price,
            'note'        => $validated['note'] ?? null,
            'status'      => 'pending',
        ]);

        return redirect()->route('orders.index')->with('success', 'Pesanan terkirim. Penjual akan mengonfirmasi pesananmu.');
    }

    /**
     * Penjual memperbarui status pesanan.
     *
     * pending   -> confirmed  : barang berubah menjadi Terjual, pesanan pending lain otomatis dibatalkan
     * pending   -> cancelled  : penjual menolak pesanan
     * confirmed -> completed  : transaksi selesai
     * confirmed -> cancelled  : transaksi batal, barang tersedia lagi
     */
    public function update(Request $request, Order $order)
    {
        $order->load('product');

        abort_unless($order->product->user_id === $request->user()->id, 403);

        // Saat menerima, penjual wajib memberi pesan (lokasi dan waktu serah terima).
        // Saat menolak atau membatalkan, alasan boleh dikosongkan.
        $validator = Validator::make($request->all(), [
            'status'      => 'required|in:confirmed,completed,cancelled',
            'seller_note' => 'nullable|string|max:500',
        ], [], ['seller_note' => 'pesan untuk pembeli']);

        $validator->sometimes('seller_note', 'required', function ($input) {
            return ($input->status ?? null) === 'confirmed';
        });

        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first());
        }

        $newStatus = $request->input('status');
        $sellerNote = $request->filled('seller_note') ? $request->input('seller_note') : null;

        $allowed = [
            'pending'   => ['confirmed', 'cancelled'],
            'confirmed' => ['completed', 'cancelled'],
        ];

        if (! in_array($newStatus, $allowed[$order->status] ?? [])) {
            return back()->with('error', 'Status pesanan ini tidak bisa diubah ke "' . (Order::STATUSES[$newStatus] ?? $newStatus) . '".');
        }

        $message = DB::transaction(function () use ($order, $newStatus, $sellerNote) {
            $product = Product::lockForUpdate()->find($order->product_id);

            if ($newStatus === 'confirmed') {
                if ($product->status !== 'available') {
                    return null;
                }

                $product->update(['status' => 'sold']);

                // Pembeli lain yang masih menunggu untuk barang yang sama dibatalkan
                Order::where('product_id', $product->id)
                    ->where('id', '!=', $order->id)
                    ->where('status', 'pending')
                    ->update([
                        'status'      => 'cancelled',
                        'seller_note' => 'Barang sudah terjual ke pembeli lain.',
                    ]);

                $order->update(['status' => 'confirmed', 'seller_note' => $sellerNote]);

                return 'Pesanan dikonfirmasi. Barang sekarang berstatus Terjual.';
            }

            if ($newStatus === 'cancelled' && $order->status === 'confirmed') {
                $product->update(['status' => 'available']);
            }

            $order->update(array_filter([
                'status'      => $newStatus,
                'seller_note' => $newStatus === 'cancelled' ? $sellerNote : null,
            ], function ($value) {
                return $value !== null;
            }));

            return $newStatus === 'completed'
                ? 'Transaksi ditandai selesai.'
                : 'Pesanan dibatalkan.';
        });

        if ($message === null) {
            return back()->with('error', 'Barang ini sudah terjual ke pembeli lain.');
        }

        return back()->with('success', $message);
    }

    /**
     * Pembeli membatalkan pesanan Pending, atau menghapus pesanan yang sudah dibatalkan dari riwayat.
     */
    public function destroy(Request $request, Order $order)
    {
        abort_unless($order->buyer_id === $request->user()->id, 403);

        if ($order->status === 'pending') {
            $order->update(['status' => 'cancelled']);

            return back()->with('success', 'Pesanan dibatalkan.');
        }

        if ($order->status === 'cancelled') {
            $order->delete();

            return back()->with('success', 'Pesanan dihapus dari riwayat.');
        }

        return back()->with('error', 'Pesanan yang sudah dikonfirmasi penjual tidak bisa dibatalkan dari sini. Hubungi penjual.');
    }
}
