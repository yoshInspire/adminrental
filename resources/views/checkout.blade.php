@extends('layouts.app')
@section('title', 'Оформление заявки — AdminRental')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8">
        <a href="{{ route('home') }}" class="hover:text-orange-400 transition-colors">Главная</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('cart') }}" class="hover:text-orange-400 transition-colors">Корзина</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-300">Оформление заявки</span>
    </nav>

    <h1 class="text-4xl font-black text-white mb-10">Оформление заявки</h1>

    <form action="{{ route('order.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Form --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Contact info --}}
                <div class="card p-6">
                    <h2 class="text-white font-bold text-lg mb-6 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-orange-500/20 flex items-center justify-center text-orange-500 text-sm font-black">1</span>
                        Контактные данные
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Имя <span class="text-orange-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                   class="input-field {{ $errors->has('name') ? 'border-red-500' : '' }}"
                                   placeholder="Иван Иванов" required>
                            @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Телефон <span class="text-orange-500">*</span></label>
                            <input type="tel" name="phone" value="{{ old('phone') }}"
                                   class="input-field {{ $errors->has('phone') ? 'border-red-500' : '' }}"
                                   placeholder="+7 (999) 000-00-00" required>
                            @error('phone')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-gray-400 text-sm mb-2">Email <span class="text-gray-600">(необязательно)</span></label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="input-field"
                                   placeholder="ivan@example.com">
                        </div>
                    </div>
                </div>

                {{-- Dates --}}
                <div class="card p-6">
                    <h2 class="text-white font-bold text-lg mb-6 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-orange-500/20 flex items-center justify-center text-orange-500 text-sm font-black">2</span>
                        Даты аренды
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Дата начала <span class="text-orange-500">*</span></label>
                            <input type="date" name="start_date" value="{{ old('start_date') }}"
                                   min="{{ date('Y-m-d') }}"
                                   class="input-field {{ $errors->has('start_date') ? 'border-red-500' : '' }}" required>
                            @error('start_date')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Дата окончания <span class="text-orange-500">*</span></label>
                            <input type="date" name="end_date" value="{{ old('end_date') }}"
                                   min="{{ date('Y-m-d') }}"
                                   class="input-field {{ $errors->has('end_date') ? 'border-red-500' : '' }}" required>
                            @error('end_date')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                {{-- Comment --}}
                <div class="card p-6">
                    <h2 class="text-white font-bold text-lg mb-6 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-orange-500/20 flex items-center justify-center text-orange-500 text-sm font-black">3</span>
                        Комментарий
                        <span class="text-gray-600 font-normal text-sm">(необязательно)</span>
                    </h2>
                    <textarea name="comment" rows="4"
                              class="input-field resize-none"
                              placeholder="Адрес доставки, особые пожелания, дополнительная информация...">{{ old('comment') }}</textarea>
                </div>
            </div>

            {{-- Summary --}}
            <div class="lg:col-span-1">
                <div class="card p-6 sticky top-24">
                    <h2 class="text-white font-bold text-lg mb-4">Ваш заказ</h2>
                    <div class="space-y-3 mb-6">
                        @foreach($cart as $item)
                        <div class="flex gap-3">
                            <div class="w-12 h-12 rounded-lg overflow-hidden flex-shrink-0 bg-[#1a1a2e]">
                                @if($item['product_image'])
                                <img src="{{ Str::startsWith($item['product_image'], 'http') ? $item['product_image'] : asset('storage/' . $item['product_image']) }}"
                                     class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-white text-sm font-medium truncate">{{ $item['product_name'] }}</div>
                                <div class="text-gray-500 text-xs">{{ $item['period_label'] }} × {{ $item['quantity'] }} шт.</div>
                            </div>
                            <div class="text-orange-400 text-sm font-bold flex-shrink-0">{{ number_format($item['total_price'], 0, '.', ' ') }} ₽</div>
                        </div>
                        @endforeach
                    </div>

                    <div class="border-t border-[#1e1e2e] pt-4 mb-6">
                        <div class="flex justify-between items-center">
                            <span class="text-white font-bold">Итого</span>
                            <span class="text-2xl font-black text-orange-500">{{ number_format($total, 0, '.', ' ') }} ₽</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary w-full justify-center text-base">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Отправить заявку
                    </button>

                    <label class="flex items-start gap-2 mt-4 cursor-pointer">
                        <input type="checkbox" name="consent" value="1" class="mt-1 rounded border-gray-600 bg-[#1a1a2e] text-orange-500 focus:ring-orange-500" {{ old('consent') ? 'checked' : '' }} required>
                        <span class="text-gray-500 text-xs leading-relaxed">
                            Соглашаюсь с
                            <a href="{{ route('terms') }}" target="_blank" class="text-orange-400 hover:underline">условиями аренды</a>,
                            <a href="{{ route('privacy') }}" target="_blank" class="text-orange-400 hover:underline">политикой конфиденциальности</a>
                            и
                            <a href="{{ route('personal-data') }}" target="_blank" class="text-orange-400 hover:underline">обработкой персональных данных</a>.
                            Мы свяжемся с вами для подтверждения в течение часа в рабочее время.
                        </span>
                    </label>
                    @error('consent')<p class="text-red-400 text-xs mt-2">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
