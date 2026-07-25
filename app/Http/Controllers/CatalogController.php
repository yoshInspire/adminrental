<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $query = Product::where('is_active', true)
            ->with(['prices', 'category', 'images']);

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->orderBy('sort_order')->get();

        $activeCategory = $request->category
            ? $categories->firstWhere('slug', $request->category)
            : null;

        $settings = [
            'meta_title'       => Setting::get('catalog_meta_title', 'Каталог проката — AdminRental'),
            'meta_description' => Setting::get('catalog_meta_description', 'Каталог оборудования AdminRental для съёмочных площадок: шатры, мебель, свет, грим и буфет.'),
        ];

        return view('catalog', compact('categories', 'products', 'activeCategory', 'settings'));
    }

    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['prices', 'category', 'images'])
            ->firstOrFail();

        $related = Product::where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['prices'])
            ->limit(4)
            ->get();

        return view('product', compact('product', 'related'));
    }
}
