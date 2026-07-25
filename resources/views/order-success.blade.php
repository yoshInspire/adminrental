@extends('layouts.app')
@section('title', 'Заявка принята — AdminRental')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
    {{-- Success icon --}}
    <div class="w-24 h-24 rounded-full bg-emerald-500/20 border-2 border-emerald-500/30 flex items-center justify-center mx-auto mb-8">
        <svg class="w-12 h-12 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
    </div>

    <h1 class="text-4xl font-black text-white mb-4">Заявка принята!</h1>
    <p class="text-gray-400 text-lg mb-8">
        Мы свяжемся с вами в течение часа для подтверждения заказа.
    </p>

    {{-- Order details --}}
    <div class="card p-6 text-left mb-8">
        <div class="flex items-center justify-between mb-6">
            <span class="text-gray-400">Номер заявки</span>
            <span class="text-orange-500 font-mono font-bold text-lg">{{ $order->order_number }}</span>
        </div>
        <div class="flex items-center justify-between mb-6">
            <span class="text-gray-400">Клиент</span>
            <span class="text-white font-semibold">{{ $order->name }}</span>
        </div>
        <div class="flex items-center justify-between mb-6">
            <span class="text-gray-400">Телефон</span>
            <span class="text-white">{{ $order->phone }}</span>
        </div>
        <div class="flex items-center justify-between mb-6">
            <span class="text-gray-400">Период аренды</span>
            <span class="text-white">{{ $order->start_date->format('d.m.Y') }} — {{ $order->end_date->format('d.m.Y') }}</span>
        </div>

        <div class="border-t border-[#1e1e2e] pt-4">
            <h3 class="text-white font-semibold mb-4">Состав заказа</h3>
            <div class="space-y-3">
                @foreach($order->items as $item)
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-400">{{ $item->product_name }} × {{ $item->quantity }} ({{ $item->period_label }})</span>
                    <span class="text-gray-300">{{ number_format($item->total_price, 0, '.', ' ') }} ₽</span>
                </div>
                @endforeach
            </div>
        </div>

        <div class="border-t border-[#1e1e2e] pt-4 mt-4 flex justify-between items-center">
            <span class="text-white font-bold">Итого</span>
            <span class="text-2xl font-black text-orange-500">{{ number_format($order->total_amount, 0, '.', ' ') }} ₽</span>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="{{ route('home') }}" class="btn-primary">
            На главную
        </a>
        <a href="{{ route('catalog') }}" class="btn-outline">
            Продолжить выбор
        </a>
    </div>
</div>
@endsection
