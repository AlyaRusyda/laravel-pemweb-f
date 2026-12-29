<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    // Landing page publik
    public function index()
    {
        $categories = Category::withCount(['products as available_count' => function ($query) {
            $query->where('status', 'available');
        }])->orderBy('name')->get();

        $latest = Product::with(['category', 'user'])
            ->where('status', 'available')
            ->latest()
            ->take(8)
            ->get();

        $availableTotal = Product::where('status', 'available')->count();

        return view('welcome', compact('categories', 'latest', 'availableTotal'));
    }
}
