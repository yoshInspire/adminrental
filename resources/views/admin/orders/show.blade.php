@extends('layouts.admin')
@section('title', 'Заказ ' . $order->order_number)

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.orders.index') }}" class="text-gray-400 hover:text-white transition-colors">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </a>
    <h1 class="text-white font-bold text-xl">Заказ <span class="text-orange-500">{{ $order->order_number }}</span></h1>
    <span class="badge-{{ $order->status_color }}">{{ $order->status_label }}</span>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Order details --}}
    <div class="lg:col-span-2 space-y-6">
        {{-- Client info --}}
        <div class="card p-6">
            <h2 class="text-white font-bold mb-4">Клиент</h2>
            <dl class="grid grid-cols-2 gap-4">
                <div>
                    <dt class="text-gray-500 text-sm mb-1">Имя</dt>
                    <dd class="text-white font-medium">{{ $order->name }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500 text-sm mb-1">Телефон</dt>
                    <dd><a href="tel:{{ preg_replace('/[^+\d]/', '', $order->phone) }}" class="text-orange-400 hover:text-orange-300">{{ $order->phone }}</a></dd>
                </div>
                @if($order->email)
                <div>
                    <dt class="text-gray-500 text-sm mb-1">Email</dt>
                    <dd><a href="mailto:{{ $order->email }}" class="text-orange-400 hover:text-orange-300">{{ $order->email }}</a></dd>
                </div>
                @endif
                <div>
                    <dt class="text-gray-500 text-sm mb-1">Период аренды</dt>
                    <dd class="text-white">{{ $order->start_date->format('d.m.Y') }} — {{ $order->end_date->format('d.m.Y') }}</dd>
                </div>
            </dl>
            @if($order->comment)
            <div class="mt-4 pt-4 border-t border-[#1e1e2e]">
                <dt class="text-gray-500 text-sm mb-1">Комментарий</dt>
                <dd class="text-gray-300">{{ $order->comment }}</dd>
            </div>
            @endif
        </div>

        {{-- Items --}}
        <div class="card overflow-hidden">
            <div class="px-6 py-4 border-b border-[#1e1e2e]">
                <h2 class="text-white font-bold">Состав заказа</h2>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Позиция</th>
                        <th>Период</th>
                        <th>Кол-во</th>
                        <th>Цена/ед.</th>
                        <th class="text-right">Итого</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                @if($item->product_image)
                                <div class="w-10 h-10 rounded-lg overflow-hidden flex-shrink-0">
                                    <img src="{{ Str::startsWith($item->product_image, 'http') ? $item->product_image : asset('storage/'.$item->product_image) }}" class="w-full h-full object-cover">
                                </div>
                                @endif
                                <span class="text-white font-medium">{{ $item->product_name }}</span>
                            </div>
                        </td>
                        <td>{{ $item->period_label }}</td>
                        <td>{{ $item->quantity }} шт.</td>
                        <td>{{ number_format($item->price_per_unit, 0, '.', ' ') }} ₽</td>
                        <td class="text-right text-white font-bold">{{ number_format($item->total_price, 0, '.', ' ') }} ₽</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-right font-bold text-white py-3 px-4">Итого:</td>
                        <td class="text-right text-xl font-black text-orange-500 py-3 px-4">{{ number_format($order->total_amount, 0, '.', ' ') }} ₽</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Status update --}}
    <div class="space-y-4">
        <div class="card p-6">
            <h2 class="text-white font-bold mb-4">Изменить статус</h2>
            <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                @csrf @method('PATCH')
                <select name="status" class="input-field mb-4">
                    @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-primary w-full justify-center text-sm">Сохранить</button>
            </form>
        </div>

        <div class="card p-6">
            <h2 class="text-white font-bold mb-4">Информация</h2>
            <dl class="space-y-3">
                <div>
                    <dt class="text-gray-500 text-xs">Создан</dt>
                    <dd class="text-gray-300 text-sm">{{ $order->created_at->format('d.m.Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500 text-xs">Обновлён</dt>
                    <dd class="text-gray-300 text-sm">{{ $order->updated_at->format('d.m.Y H:i') }}</dd>
                </div>
            </dl>
        </div>
    </div>
</div>
@endsection
