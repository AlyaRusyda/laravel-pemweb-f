<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Katalog publik: pencarian + filter kategori, rentang harga, kondisi, dan urutan.
     */
    public function index(Request $request)
    {
        $request->validate([
            'category'  => 'nullable|integer',
            'condition' => 'nullable|in:new,like_new,used',
            'min_price' => 'nullable|integer|min:0',
            'max_price' => 'nullable|integer|min:0',
            'sort'      => 'nullable|in:latest,price_asc,price_desc',
        ]);

        $categories = Category::orderBy('name')->get();

        $products = Product::with(['category', 'user'])
            ->where('status', 'available')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->search . '%')
                        ->orWhere('description', 'like', '%' . $request->search . '%');
                });
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->category);
            })
            ->when($request->filled('condition'), function ($query) use ($request) {
                $query->where('condition', $request->condition);
            })
            ->when($request->filled('min_price'), function ($query) use ($request) {
                $query->where('price', '>=', $request->min_price);
            })
            ->when($request->filled('max_price'), function ($query) use ($request) {
                $query->where('price', '<=', $request->max_price);
            })
            ->when($request->sort === 'price_asc', function ($query) {
                $query->orderBy('price');
            })
            ->when($request->sort === 'price_desc', function ($query) {
                $query->orderByDesc('price');
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Barang yang dijual oleh user yang sedang login.
     */
    public function myProducts(Request $request)
    {
        $products = $request->user()
            ->products()
            ->with('category')
            ->withCount(['orders as pending_orders_count' => function ($query) {
                $query->where('status', 'pending');
            }])
            ->latest()
            ->paginate(12);

        $counts = [
            'available' => $request->user()->products()->where('status', 'available')->count(),
            'sold'      => $request->user()->products()->where('status', 'sold')->count(),
        ];

        return view('products.my-products', compact('products', 'counts'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'price'       => 'required|integer|min:1000|max:100000000',
            'condition'   => 'required|in:new,like_new,used',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product = $request->user()->products()->create($validated);

        return redirect()->route('products.show', $product)->with('success', 'Barang berhasil dipasang. Sekarang sudah tampil di katalog.');
    }

    /**
     * Detail barang (publik). Pembeli melihat tombol pesan, pemilik melihat aksi kelola.
     */
    public function show(Request $request, Product $product)
    {
        $product->load(['category', 'user']);

        $user = $request->user();

        // Pesanan aktif milik pembeli yang sedang login untuk barang ini
        $myOrder = null;
        if ($user) {
            $myOrder = $product->orders()
                ->where('buyer_id', $user->id)
                ->whereIn('status', ['pending', 'confirmed'])
                ->latest()
                ->first();
        }

        // Jumlah pesanan yang menunggu (hanya relevan untuk pemilik)
        $pendingCount = 0;
        if ($user && $user->id === $product->user_id) {
            $pendingCount = $product->orders()->where('status', 'pending')->count();
        }

        $moreFromSeller = Product::with('category')
            ->where('user_id', $product->user_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'available')
            ->latest()
            ->take(4)
            ->get();

        $sellerActive = Product::where('user_id', $product->user_id)->where('status', 'available')->count();

        return view('products.show', compact('product', 'myOrder', 'pendingCount', 'moreFromSeller', 'sellerActive'));
    }

    public function edit(Product $product)
    {
        Gate::authorize('update', $product);

        if (! $product->isAvailable()) {
            return redirect()->route('products.show', $product)
                ->with('error', 'Barang yang sudah terjual tidak bisa diubah.');
        }

        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        Gate::authorize('update', $product);

        if (! $product->isAvailable()) {
            return redirect()->route('products.show', $product)
                ->with('error', 'Barang yang sudah terjual tidak bisa diubah.');
        }

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'price'       => 'required|integer|min:1000|max:100000000',
            'condition'   => 'required|in:new,like_new,used',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('products.show', $product)->with('success', 'Perubahan barang disimpan.');
    }

    public function destroy(Product $product)
    {
        Gate::authorize('delete', $product);

        // Barang terjual adalah bagian dari riwayat transaksi, jadi tidak boleh dihapus
        if (! $product->isAvailable()) {
            return back()->with('error', 'Barang yang sudah terjual tidak bisa dihapus karena tercatat di riwayat transaksi.');
        }

        // Pesanan yang masih menunggu harus diputuskan dulu agar pembeli tidak kehilangan pesanannya diam-diam
        if ($product->orders()->where('status', 'pending')->exists()) {
            return back()->with('error', 'Masih ada pesanan yang menunggu. Terima atau tolak dulu sebelum menghapus barang.');
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.my')->with('success', 'Barang dihapus.');
    }
}
