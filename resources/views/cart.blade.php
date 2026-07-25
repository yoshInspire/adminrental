@extends('layouts.app')
@section('title', 'Корзина — AdminRental')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8">
        <a href="{{ route('home') }}" class="hover:text-orange-400 transition-colors">Главная</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-300">Корзина</span>
    </nav>

    <h1 class="text-4xl font-black text-white mb-8">
        Корзина
        @if(count($cart) > 0)
        <span class="text-gray-600 font-normal text-2xl ml-2">{{ collect($cart)->sum('quantity') }} позиций</span>
        @endif
    </h1>

    @if(empty($cart))
    <div class="text-center py-24 card">
        <div class="text-8xl mb-6">🛒</div>
        <h2 class="text-2xl font-bold text-white mb-3">Корзина пуста</h2>
        <p class="text-gray-500 mb-8">Добавьте оборудование из каталога</p>
        <a href="{{ route('catalog') }}" class="btn-primary inline-flex">Перейти в каталог</a>
    </div>
    @else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Cart items --}}
        <div class="lg:col-span-2 space-y-4">
            @foreach($cart as $key => $item)
            <div class="card p-5 flex gap-4">
                {{-- Image --}}
                <div class="w-20 h-20 rounded-xl overflow-hidden flex-shrink-0 bg-[#1a1a2e]">
                    @if($item['product_image'])
                    <img src="{{ Str::startsWith($item['product_image'], 'http') ? $item['product_image'] : asset('storage/' . $item['product_image']) }}"
                         alt="{{ $item['product_name'] }}"
                         class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    @endif
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <h3 class="text-white font-semibold truncate">{{ $item['product_name'] }}</h3>
                    <p class="text-gray-500 text-sm mt-1">{{ $item['period_label'] }} · {{ number_format($item['price_per_unit'], 0, '.', ' ') }} ₽/ед.</p>

                    <div class="flex items-center gap-3 mt-3">
                        {{-- Quantity update --}}
                        <form action="{{ route('cart.update', $key) }}" method="POST" class="flex items-center gap-2">
                            @csrf @method('PATCH')
                            <input type="hidden" name="period" value="{{ $item['period'] }}">
                            <button type="button" onclick="this.form.querySelector('[name=quantity]').stepDown(); this.form.submit()" class="w-8 h-8 rounded-lg bg-[#1e1e2e] hover:bg-[#2a2a3e] text-white font-bold transition-colors flex items-center justify-center text-sm">−</button>
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="999"
                                   class="qty-input w-14"
                                   onchange="this.form.submit()">
                            <button type="button" onclick="this.form.querySelector('[name=quantity]').stepUp(); this.form.submit()" class="w-8 h-8 rounded-lg bg-[#1e1e2e] hover:bg-[#2a2a3e] text-white font-bold transition-colors flex items-center justify-center text-sm">+</button>
                        </form>
                    </div>
                </div>

                {{-- Price & Remove --}}
                <div class="flex flex-col items-end justify-between flex-shrink-0">
                    <form action="{{ route('cart.remove', $key) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-gray-600 hover:text-red-400 transition-colors p-1">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </form>
                    <div class="text-right">
                        <div class="text-orange-500 font-black text-lg">{{ number_format($item['total_price'], 0, '.', ' ') }} ₽</div>
                    </div>
                </div>
            </div>
            @endforeach

            <div class="flex justify-end">
                <form action="{{ route('cart.clear') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-gray-500 hover:text-red-400 text-sm transition-colors flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Очистить корзину
                    </button>
                </form>
            </div>
        </div>

        {{-- Order summary --}}
        <div class="lg:col-span-1">
            <div class="card p-6 sticky top-24">
                <h2 class="text-white font-bold text-xl mb-6">Итого</h2>

                <div class="space-y-3 mb-6">
                    @foreach($cart as $item)
                    <div class="flex items-start justify-between gap-3 text-sm">
                        <span class="text-gray-400 flex-1 truncate">{{ $item['product_name'] }} × {{ $item['quantity'] }}</span>
                        <span class="text-gray-300 flex-shrink-0">{{ number_format($item['total_price'], 0, '.', ' ') }} ₽</span>
                    </div>
                    @endforeach
                </div>

                <div class="border-t border-[#1e1e2e] pt-4 mb-6">
                    <div class="flex items-center justify-between">
                        <span class="text-white font-bold">Итого к оплате</span>
                        <span class="text-2xl font-black text-orange-500">{{ number_format($total, 0, '.', ' ') }} ₽</span>
                    </div>
                    <p class="text-gray-600 text-xs mt-2">* Окончательная стоимость уточняется при подтверждении заказа</p>
                </div>

                <a href="{{ route('checkout') }}" class="btn-primary w-full justify-center text-base">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Оформить заявку
                </a>

                <a href="{{ route('catalog') }}" class="btn-outline w-full justify-center mt-3 text-sm">
                    Продолжить выбор
                </a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
