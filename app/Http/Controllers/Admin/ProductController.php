<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = \App\Models\Product::with(['category', 'prices'])
            ->orderBy('sort_order')
            ->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = \App\Models\Category::where('is_active', true)->orderBy('sort_order')->get();
        $periods = \App\Models\ProductPrice::PERIODS;
        return view('admin.products.form', compact('categories', 'periods'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'name'             => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:products,slug',
            'description'      => 'nullable|string',
            'stock_quantity'   => 'required|integer|min:1',
            'is_active'        => 'boolean',
            'sort_order'       => 'integer',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'prices'           => 'required|array',
            'prices.*'         => 'required|numeric|min:0',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = \Illuminate\Support\Str::slug($data['name']) . '-' . uniqid();
        }
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('main_image')) {
            $data['main_image'] = $request->file('main_image')->store('products', 'public');
        }

        $product = \App\Models\Product::create($data);

        foreach ($request->prices as $period => $price) {
            if ($price > 0) {
                $product->prices()->create([
                    'period'       => $period,
                    'period_label' => \App\Models\ProductPrice::PERIODS[$period] ?? $period,
                    'price'        => $price,
                ]);
            }
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $img) {
                $path = $img->store('products', 'public');
                $product->images()->create(['image_path' => $path, 'sort_order' => $i]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Товар создан');
    }

    public function edit(\App\Models\Product $product)
    {
        $product->load(['prices', 'images']);
        $categories = \App\Models\Category::where('is_active', true)->orderBy('sort_order')->get();
        $periods = \App\Models\ProductPrice::PERIODS;
        return view('admin.products.form', compact('product', 'categories', 'periods'));
    }

    public function update(Request $request, \App\Models\Product $product)
    {
        $data = $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'name'             => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:products,slug,' . $product->id,
            'description'      => 'nullable|string',
            'stock_quantity'   => 'required|integer|min:1',
            'is_active'        => 'boolean',
            'sort_order'       => 'integer',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'prices'           => 'required|array',
            'prices.*'         => 'required|numeric|min:0',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('main_image')) {
            $data['main_image'] = $request->file('main_image')->store('products', 'public');
        }

        $product->update($data);

        $product->prices()->delete();
        foreach ($request->prices as $period => $price) {
            if ($price > 0) {
                $product->prices()->create([
                    'period'       => $period,
                    'period_label' => \App\Models\ProductPrice::PERIODS[$period] ?? $period,
                    'price'        => $price,
                ]);
            }
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $img) {
                $path = $img->store('products', 'public');
                $product->images()->create(['image_path' => $path, 'sort_order' => $i]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Товар обновлён');
    }

    public function destroy(\App\Models\Product $product)
    {
        $product->delete();
        return back()->with('success', 'Товар удалён');
    }
}
