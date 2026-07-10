@extends('layouts.admin')
@section('title', 'Дашборд')

@section('content')
{{-- Stats --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
    @foreach([
        ['label' => 'Новых заказов', 'value' => $stats['orders_new'], 'color' => 'blue', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>'],
        ['label' => 'Всего заказов', 'value' => $stats['orders_total'], 'color' => 'orange', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>'],
        ['label' => 'Позиций каталога', 'value' => $stats['products'], 'color' => 'purple', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>'],
        ['label' => 'Выручка', 'value' => number_format($stats['revenue'], 0, '.', ' ') . ' ₽', 'color' => 'green', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
    ] as $stat)
    @php
    $colors = ['blue' => 'blue-500', 'orange' => 'orange-500', 'purple' => 'purple-500', 'green' => 'emerald-500'];
    $c = $colors[$stat['color']];
    @endphp
    <div class="card p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">{{ $stat['label'] }}</p>
                <p class="text-2xl font-black text-white">{{ $stat['value'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-{{ $c }}/15 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-{{ $c }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">{!! $stat['icon'] !!}</svg>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Quick actions --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <a href="{{ route('admin.products.create') }}" class="card p-4 flex items-center gap-3 hover:border-orange-500/30 transition-colors">
        <div class="w-9 h-9 rounded-lg bg-orange-500/15 flex items-center justify-center">
            <svg class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        </div>
        <span class="text-white font-medium text-sm">Добавить товар</span>
    </a>
    <a href="{{ route('admin.categories.index') }}" class="card p-4 flex items-center gap-3 hover:border-orange-500/30 transition-colors">
        <div class="w-9 h-9 rounded-lg bg-purple-500/15 flex items-center justify-center">
            <svg class="w-5 h-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
        </div>
        <span class="text-white font-medium text-sm">Управление категориями</span>
    </a>
    <a href="{{ route('admin.orders.index') }}" class="card p-4 flex items-center gap-3 hover:border-orange-500/30 transition-colors">
        <div class="w-9 h-9 rounded-lg bg-blue-500/15 flex items-center justify-center">
            <svg class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </div>
        <span class="text-white font-medium text-sm">Все заказы</span>
    </a>
</div>

{{-- Recent orders --}}
<div class="card overflow-hidden">
    <div class="px-6 py-4 border-b border-[#1e1e2e] flex items-center justify-between">
        <h2 class="text-white font-bold">Последние заказы</h2>
        <a href="{{ route('admin.orders.index') }}" class="text-orange-400 text-sm hover:text-orange-300 transition-colors">Все заказы →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>№ Заказа</th>
                    <th>Клиент</th>
                    <th>Телефон</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td class="font-mono text-orange-400">{{ $order->order_number }}</td>
                    <td class="text-white font-medium">{{ $order->name }}</td>
                    <td>{{ $order->phone }}</td>
                    <td class="text-white font-semibold">{{ number_format($order->total_amount, 0, '.', ' ') }} ₽</td>
                    <td>
                        <span class="badge-{{ $order->status_color }}">{{ $order->status_label }}</span>
                    </td>
                    <td class="text-gray-500">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-gray-400 hover:text-orange-400 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-gray-600 py-8">Заказов пока нет</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
