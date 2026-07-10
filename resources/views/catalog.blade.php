@extends('layouts.app')

@section('title', $settings['meta_title'])
@section('description', $settings['meta_description'])

@push('structured_data')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "ItemList",
  "name": "Каталог аренды",
  "url": "{{ route('catalog') }}",
  "numberOfItems": {{ $products->count() }}
}
</script>
@endpush

@section('content')
{{-- Page Header --}}
<div class="bg-[#0a0a12] border-b border-[#1e1e2e]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-orange-400 transition-colors">Главная</a>
            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-300">Каталог</span>
        </nav>
        <h1 class="text-4xl md:text-5xl font-black text-white">
            @if($activeCategory)
                {{ $activeCategory->name }}
            @else
                Каталог <span class="text-orange-500">аренды</span>
            @endif
        </h1>
        <p class="text-gray-500 mt-3">Найдено позиций: {{ $products->count() }}</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col lg:flex-row gap-8">

        {{-- Sidebar / Filters --}}
        <aside class="lg:w-64 flex-shrink-0">
            {{-- Search --}}
            <form method="GET" action="{{ route('catalog') }}" class="mb-6">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Поиск по каталогу..."
                           class="input-field pr-10">
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-orange-500 transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </div>
            </form>

            {{-- Categories --}}
            <div class="card p-4">
                <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    Категории
                </h3>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('catalog', request()->except('category')) }}"
                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition-colors {{ !$activeCategory ? 'bg-orange-500/10 text-orange-400' : 'text-gray-400 hover:text-white hover:bg-[#1e1e2e]' }}">
                            <span>Все категории</span>
                            <span class="text-xs">{{ $products->count() }}</span>
                        </a>
                    </li>
                    @foreach($categories as $cat)
                    <li>
                        <a href="{{ route('catalog', array_merge(request()->except('category'), ['category' => $cat->slug])) }}"
                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition-colors {{ $activeCategory?->id === $cat->id ? 'bg-orange-500/10 text-orange-400' : 'text-gray-400 hover:text-white hover:bg-[#1e1e2e]' }}">
                            <span class="flex items-center gap-2">
                                <span>{{ $cat->icon ?: '📦' }}</span>
                                {{ $cat->name }}
                            </span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </aside>

        {{-- Products Grid --}}
        <div class="flex-1">
            @if($products->isEmpty())
            <div class="text-center py-24">
                <div class="text-6xl mb-6">🔍</div>
                <h3 class="text-xl font-bold text-white mb-2">Ничего не найдено</h3>
                <p class="text-gray-500">Попробуйте изменить параметры поиска</p>
                <a href="{{ route('catalog') }}" class="btn-outline mt-6 inline-flex">Сбросить фильтры</a>
            </div>
            @else
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
