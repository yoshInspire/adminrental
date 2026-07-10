@extends('layouts.app')

@section('title', ($product->meta_title ?: $product->name) . ' — аренда')
@section('description', $product->meta_description ?: $product->description)
@section('og_title', $product->name)
@section('og_image', $product->main_image ? (Str::startsWith($product->main_image, 'http') ? $product->main_image : asset('storage/'.$product->main_image)) : '')

@push('structured_data')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Product",
  "name": "{{ $product->name }}",
  "description": "{{ $product->description }}",
  "category": "{{ $product->category->name }}",
  "offers": {
    "@@type": "AggregateOffer",
    "priceCurrency": "RUB",
    "lowPrice": {{ $product->prices->min('price') ?? 0 }},
    "highPrice": {{ $product->prices->max('price') ?? 0 }},
    "availability": "https://schema.org/InStock"
  }
}
</script>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8">
        <a href="{{ route('home') }}" class="hover:text-orange-400 transition-colors">Главная</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('catalog') }}" class="hover:text-orange-400 transition-colors">Каталог</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('catalog', ['category' => $product->category->slug]) }}" class="hover:text-orange-400 transition-colors">{{ $product->category->name }}</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-300">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        {{-- Gallery --}}
        <div>
            <div class="rounded-2xl overflow-hidden aspect-[4/3] mb-4 bg-[#0f0f1a]">
                @if($product->main_image)
                <img id="main-img"
                     src="{{ Str::startsWith($product->main_image, 'http') ? $product->main_image : asset('storage/' . $product->main_image) }}"
                     alt="{{ $product->name }}"
                     class="w-full h-full object-cover">
                @else
                <div class="w-full h-full flex items-center justify-center">
                    <svg class="w-24 h-24 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                @endif
            </div>
            @if($product->images->count() > 0)
            <div class="grid grid-cols-4 gap-2">
                @if($product->main_image)
                <button onclick="switchImg(this, '{{ Str::startsWith($product->main_image, 'http') ? $product->main_image : asset('storage/' . $product->main_image) }}')"
                        class="rounded-xl overflow-hidden aspect-square border-2 border-orange-500/50">
                    <img src="{{ Str::startsWith($product->main_image, 'http') ? $product->main_image : asset('storage/' . $product->main_image) }}" class="w-full h-full object-cover">
                </button>
                @endif
                @foreach($product->images as $img)
                <button onclick="switchImg(this, '{{ Str::startsWith($img->image_path, 'http') ? $img->image_path : asset('storage/' . $img->image_path) }}')"
                        class="rounded-xl overflow-hidden aspect-square border-2 border-transparent hover:border-orange-500/50 transition-colors">
                    <img src="{{ Str::startsWith($img->image_path, 'http') ? $img->image_path : asset('storage/' . $img->image_path) }}" class="w-full h-full object-cover">
                </button>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Product Info --}}
        <div data-product-id="{{ $product->id }}">
            <span class="badge-orange mb-4">{{ $product->category->name }}</span>
            <h1 class="text-4xl font-black text-white mb-4">{{ $product->name }}</h1>

            @if($product->description)
            <p class="text-gray-400 leading-relaxed mb-8">{{ $product->description }}</p>
            @endif

            {{-- Pricing table --}}
            <div class="card p-6 mb-6">
                <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Тарифы аренды
                </h3>
                <div class="grid grid-cols-2 gap-3">
                    @foreach($product->prices->sortBy(fn($p) => array_search($p->period, ['day','days_2_3','week','month'])) as $priceItem)
                    <button type="button"
                            class="period-btn p-4 rounded-xl text-left {{ $loop->first ? 'active' : '' }}"
                            data-period="{{ $priceItem->period }}"
                            onclick="selectPeriodProduct(this, {{ $product->id }})">
                        <div class="text-xs text-gray-500 mb-1">{{ $priceItem->period_label }}</div>
                        <div class="text-xl font-black {{ $loop->first ? 'text-orange-500' : 'text-white' }} period-price">
                            {{ number_format($priceItem->price, 0, '.', ' ') }} ₽
                        </div>
                    </button>
                    @endforeach
                </div>
            </div>

            {{-- Add to cart --}}
            <form action="{{ route('cart.add') }}" method="POST" class="add-to-cart-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="period" value="{{ $product->prices->first()?->period ?? 'day' }}" id="period-input-{{ $product->id }}">

                <div class="flex items-center gap-4 mb-4">
                    <div>
                        <label class="text-gray-400 text-sm mb-2 block">Количество</label>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="changeQty(-1)" class="w-10 h-10 rounded-lg bg-[#1e1e2e] hover:bg-[#2a2a3e] text-white font-bold transition-colors flex items-center justify-center">−</button>
                            <input type="number" name="quantity" id="qty" value="1" min="1" max="999" class="qty-input">
                            <button type="button" onclick="changeQty(1)" class="w-10 h-10 rounded-lg bg-[#1e1e2e] hover:bg-[#2a2a3e] text-white font-bold transition-colors flex items-center justify-center">+</button>
                        </div>
                    </div>
                    <div class="flex-1">
                        <div class="text-gray-400 text-sm mb-2">Итого</div>
                        <div class="text-3xl font-black text-orange-500 price-display" id="price-{{ $product->id }}">
                            {{ number_format($product->prices->first()?->price ?? 0, 0, '.', ' ') }} ₽
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full text-base py-4 justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Добавить в корзину
                </button>
            </form>

            {{-- In stock --}}
            <div class="mt-4 flex items-center gap-2 text-sm text-gray-500">
                <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                В наличии: {{ $product->stock_quantity }} шт.
            </div>
        </div>
    </div>

    {{-- Related products --}}
    @if($related->count() > 0)
    <div class="mt-20">
        <h2 class="text-2xl font-bold text-white mb-8">Похожее оборудование</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($related as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function switchImg(btn, src) {
    document.getElementById('main-img').src = src;
    document.querySelectorAll('[onclick^="switchImg"]').forEach(b => b.classList.remove('border-orange-500/50'));
    btn.classList.add('border-orange-500/50');
}

function changeQty(delta) {
    const input = document.getElementById('qty');
    const val = parseInt(input.value) + delta;
    if (val >= 1 && val <= 999) input.value = val;
    updateTotal();
}

function updateTotal() {
    const qty = parseInt(document.getElementById('qty').value) || 1;
    const priceText = document.querySelector('#price-{{ $product->id }}').dataset.unit;
    if (priceText) {
        document.getElementById('price-{{ $product->id }}').textContent = (parseFloat(priceText) * qty).toLocaleString('ru') + ' ₽';
    }
}

function selectPeriodProduct(btn, productId) {
    const container = btn.closest('[data-product-id]');
    container.querySelectorAll('.period-btn').forEach(b => {
        b.classList.remove('active');
        b.querySelector('.period-price')?.classList.replace('text-orange-500', 'text-white');
    });
    btn.classList.add('active');
    btn.querySelector('.period-price')?.classList.replace('text-white', 'text-orange-500');

    document.getElementById('period-input-' + productId).value = btn.dataset.period;

    fetch(`/api/price?product_id=${productId}&period=${btn.dataset.period}`)
        .then(r => r.json())
        .then(data => {
            const display = document.getElementById('price-' + productId);
            display.textContent = data.formatted;
            display.dataset.unit = data.price;
        });
}
</script>
@endpush
