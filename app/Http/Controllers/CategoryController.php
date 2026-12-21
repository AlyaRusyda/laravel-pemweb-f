<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Pengelolaan kategori hanya untuk admin (users.is_admin = true).
 */
class CategoryController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->is_admin, 403);

        $categories = Category::withCount('products')
            ->orderBy('name')
            ->paginate(15);

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->is_admin, 403);

        $validated = $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string|max:255',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        Category::create($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        abort_unless($request->user()->is_admin, 403);

        // Error bag terpisah supaya pesan galat tampil di baris yang sedang diubah, bukan di form tambah
        $validated = $request->validateWithBag('category_update', [
            'name'        => 'required|string|max:100|unique:categories,name,' . $category->id,
            'description' => 'nullable|string|max:255',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Request $request, Category $category)
    {
        abort_unless($request->user()->is_admin, 403);

        // Relasi produk memakai cascade, jadi kategori yang masih berisi barang tidak boleh dihapus
        if ($category->products()->exists()) {
            return back()->with('error', 'Kategori ini masih berisi barang. Pindahkan atau hapus barangnya terlebih dahulu.');
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori dihapus.');
    }
}
