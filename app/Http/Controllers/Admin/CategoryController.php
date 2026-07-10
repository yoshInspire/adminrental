<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = \App\Models\Category::withCount('products')->orderBy('sort_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'icon'       => 'nullable|string|max:50',
            'sort_order' => 'integer',
            'is_active'  => 'boolean',
        ]);
        $data['slug'] = \Illuminate\Support\Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);
        \App\Models\Category::create($data);
        return back()->with('success', 'Категория создана');
    }

    public function update(Request $request, \App\Models\Category $category)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'icon'       => 'nullable|string|max:50',
            'sort_order' => 'integer',
            'is_active'  => 'boolean',
        ]);
        $data['slug'] = \Illuminate\Support\Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $category->update($data);
        return back()->with('success', 'Категория обновлена');
    }

    public function destroy(\App\Models\Category $category)
    {
        $category->delete();
        return back()->with('success', 'Категория удалена');
    }
}
