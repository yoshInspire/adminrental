@extends('layouts.admin')
@section('title', 'Заказы')

@section('content')
{{-- Filters --}}
<form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap gap-3 mb-6">
    <input type="text" name="search" value="{{ request('search') }}"
           class="input-field w-64" placeholder="Поиск по номеру, имени, телефону">
    <select name="status" class="input-field w-48">
        <option value="">Все статусы</option>
        @foreach($statuses as $key => $label)
        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn-primary py-3 px-5 text-sm">Найти</button>
    @if(request()->hasAny(['search', 'status']))
    <a href="{{ route('admin.orders.index') }}" class="btn-outline py-3 px-5 text-sm">Сбросить</a>
    @endif
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>№ Заказа</th>
                    <th>Клиент</th>
                    <th>Телефон</th>
                    <th>Период</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                    <th>Создан</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="font-mono text-orange-400 font-semibold">{{ $order->order_number }}</td>
                    <td class="text-white font-medium">{{ $order->name }}</td>
                    <td><a href="tel:{{ preg_replace('/[^+\d]/', '', $order->phone) }}" class="text-gray-300 hover:text-orange-400 transition-colors">{{ $order->phone }}</a></td>
                    <td class="text-gray-400 text-xs">{{ $order->start_date->format('d.m.Y') }}<br>{{ $order->end_date->format('d.m.Y') }}</td>
                    <td class="text-white font-bold">{{ number_format($order->total_amount, 0, '.', ' ') }} ₽</td>
                    <td><span class="badge-{{ $order->status_color }}">{{ $order->status_label }}</span></td>
                    <td class="text-gray-500 text-xs">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-gray-400 hover:text-orange-400 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-gray-600 py-10">Заказов не найдено</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
    <div class="px-6 py-4 border-t border-[#1e1e2e]">
        {{ $orders->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection
