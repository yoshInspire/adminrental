@extends('layouts.admin')
@section('title', isset($product) ? 'Редактировать: ' . $product->name : 'Новый товар')

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.products.index') }}" class="text-gray-400 hover:text-white transition-colors">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </a>
    <h1 class="text-white font-bold text-lg">{{ isset($product) ? 'Редактировать товар' : 'Новый товар' }}</h1>
</div>

<form action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}"
      method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($product)) @method('PUT') @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main info --}}
        <div class="lg:col-span-2 space-y-5">
            <div class="card p-6 space-y-4">
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Название <span class="text-orange-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}"
                           class="input-field" required placeholder="Например: Палатка 3×3 м">
                </div>
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Категория <span class="text-orange-500">*</span></label>
                    <select name="category_id" class="input-field" required>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Описание</label>
                    <textarea name="description" rows="4" class="input-field resize-none"
                              placeholder="Размеры, материал, особенности...">{{ old('description', $product->description ?? '') }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Количество в наличии</label>
                        <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity ?? 1) }}"
                               min="1" class="input-field">
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Порядок сортировки</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}"
                               class="input-field">
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                           {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}
                           class="w-4 h-4 accent-orange-500">
                    <label for="is_active" class="text-gray-300 text-sm cursor-pointer">Показывать на сайте</label>
                </div>
            </div>

            {{-- Prices --}}
            <div class="card p-6">
                <h2 class="text-white font-bold mb-4">Тарифы аренды</h2>
                <div class="grid grid-cols-2 gap-4">
                    @foreach($periods as $key => $label)
                    @php $existingPrice = isset($product) ? $product->prices->firstWhere('period', $key)?->price : null; @endphp
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">{{ $label }}, ₽</label>
                        <input type="number" name="prices[{{ $key }}]"
                               value="{{ old("prices.$key", $existingPrice ?? '') }}"
                               min="0" step="1" class="input-field" placeholder="0">
                    </div>
                    @endforeach
                </div>
                <p class="text-gray-600 text-xs mt-3">Оставьте 0 или пустым, если тариф не используется</p>
            </div>

            {{-- SEO --}}
            <div class="card p-6">
                <h2 class="text-white font-bold mb-4">SEO</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Meta Title</label>
                        <input type="text" name="meta_title" value="{{ old('meta_title', $product->meta_title ?? '') }}"
                               class="input-field" maxlength="255" placeholder="Оставьте пустым для автогенерации">
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Meta Description</label>
                        <textarea name="meta_description" rows="2" class="input-field resize-none" maxlength="500"
                                  placeholder="Краткое описание для поисковиков">{{ old('meta_description', $product->meta_description ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-5">
            {{-- Main image --}}
            <div class="card p-6">
                <h2 class="text-white font-bold mb-4">Главное фото</h2>
                @if(isset($product) && $product->main_image)
                <div class="mb-3 rounded-xl overflow-hidden aspect-square">
                    <img src="{{ Str::startsWith($product->main_image, 'http') ? $product->main_image : asset('storage/' . $product->main_image) }}"
                         class="w-full h-full object-cover">
                </div>
                @endif
                <input type="file" name="main_image" accept="image/*" class="input-field text-sm py-2 cursor-pointer">
            </div>

            {{-- Additional images --}}
            <div class="card p-6">
                <h2 class="text-white font-bold mb-4">Дополнительные фото</h2>
                @if(isset($product) && $product->images->count() > 0)
                <div class="grid grid-cols-3 gap-2 mb-3">
                    @foreach($product->images as $img)
                    <div class="rounded-lg overflow-hidden aspect-square">
                        <img src="{{ Str::startsWith($img->image_path, 'http') ? $img->image_path : asset('storage/' . $img->image_path) }}"
                             class="w-full h-full object-cover">
                    </div>
                    @endforeach
                </div>
                @endif
                <input type="file" name="images[]" accept="image/*" multiple class="input-field text-sm py-2 cursor-pointer">
                <p class="text-gray-600 text-xs mt-2">Можно выбрать несколько файлов</p>
            </div>

            {{-- Actions --}}
            <div class="card p-6 space-y-3">
                <button type="submit" class="btn-primary w-full justify-center">
                    {{ isset($product) ? 'Сохранить изменения' : 'Создать товар' }}
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn-outline w-full justify-center text-sm">Отмена</a>
            </div>
        </div>
    </div>
</form>
@endsection
