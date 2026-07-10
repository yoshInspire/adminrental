@php
    $firstPrice = $product->prices->first();
    $dayPrice = $product->prices->firstWhere('period', 'day');
@endphp

<div class="card group" data-product-id="{{ $product->id }}">
    {{-- Image placeholder --}}
    <div class="relative overflow-hidden aspect-[4/3]">
        @if($product->main_image)
        <img src="{{ asset('storage/' . $product->main_image) }}"
             alt="{{ $product->name }}"
             class="w-full h-full object-contain bg-white p-2">
        @else
        <div class="w-full h-full flex items-center justify-center relative overflow-hidden" style="background: linear-gradient(135deg, #0c0c18 0%, #111120 100%);">
            <div class="absolute inset-0" style="background-image: linear-gradient(rgba(255,255,255,0.015) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.015) 1px, transparent 1px); background-size: 24px 24px;"></div>
            <div class="relative z-10 w-16 h-16 rounded-2xl border border-orange-500/20 bg-orange-500/5 flex items-center justify-center group-hover:border-orange-500/40 group-hover:bg-orange-500/10 transition-all duration-300">
                <svg class="w-8 h-8 text-orange-500/30 group-hover:text-orange-500/50 transition-colors duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        </div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

        {{-- Category badge --}}
        @if(isset($product->category))
        <div class="absolute top-3 left-3">
            <span class="badge-orange text-xs">{{ $product->category->name }}</span>
        </div>
        @endif
    </div>

    {{-- Content --}}
    <div class="p-5">
        <h3 class="text-white font-bold text-lg mb-1 leading-tight">
            <a href="{{ route('product.show', $product->slug) }}" class="hover:text-orange-400 transition-colors">
                {{ $product->name }}
            </a>
        </h3>
        @if($product->description)
        <p class="text-gray-500 text-sm mb-4 line-clamp-2">{{ $product->description }}</p>
        @endif

        {{-- Period selector --}}
        @if($product->prices->count() > 1)
        <div class="flex flex-wrap gap-2 mb-4">
            @foreach($product->prices->sortBy(fn($p) => array_search($p->period, ['day','days_2_3','week','month'])) as $priceItem)
            <button type="button"
                    class="period-btn {{ $loop->first ? 'active' : '' }}"
                    data-period="{{ $priceItem->period }}"
                    onclick="selectPeriod(this, {{ $product->id }})">
                {{ $priceItem->period_label }}
            </button>
            @endforeach
        </div>
        @endif

        {{-- Price & Add to cart --}}
        <div class="flex items-center justify-between gap-3">
            <div>
                <div class="text-2xl font-black text-orange-500 price-display" id="price-{{ $product->id }}">
                    {{ number_format($firstPrice?->price ?? 0, 0, '.', ' ') }} ₽
                </div>
                <div class="text-gray-600 text-xs" id="period-label-{{ $product->id }}">{{ $firstPrice?->period_label ?? '' }}</div>
            </div>

            <form action="{{ route('cart.add') }}" method="POST" class="add-to-cart-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="period" value="{{ $firstPrice?->period ?? 'day' }}" id="period-input-{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn-primary text-sm py-2.5 px-4">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    В корзину
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function selectPeriod(btn, productId) {
    const card = btn.closest('[data-product-id]');
    card.querySelectorAll('.period-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const period = btn.dataset.period;
    document.getElementById('period-input-' + productId).value = period;

    fetch(`/api/price?product_id=${productId}&period=${period}`)
        .then(r => r.json())
        .then(data => {
            document.getElementById('price-' + productId).textContent = data.formatted;
            document.getElementById('period-label-' + productId).textContent = data.period_label;
        });
}
</script>
