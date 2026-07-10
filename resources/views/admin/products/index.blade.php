@extends('layouts.admin')
@section('title', 'Каталог товаров')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div></div>
    <a href="{{ route('admin.products.create') }}" class="btn-primary text-sm py-2.5 px-5">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Добавить товар
    </a>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Фото</th>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Цена (1 день)</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        <div class="w-12 h-12 rounded-lg overflow-hidden bg-[#1a1a2e]">
                            @if($product->main_image)
                            <img src="{{ Str::startsWith($product->main_image, 'http') ? $product->main_image : asset('storage/' . $product->main_image) }}"
                                 class="w-full h-full object-cover">
                            @endif
                        </div>
                    </td>
                    <td class="text-white font-medium">{{ $product->name }}</td>
                    <td class="text-gray-400">{{ $product->category->name }}</td>
                    <td class="text-orange-400 font-semibold">
                        @php $dayPrice = $product->prices->firstWhere('period', 'day'); @endphp
                        {{ $dayPrice ? number_format($dayPrice->price, 0, '.', ' ') . ' ₽' : '—' }}
                    </td>
                    <td>
                        @if($product->is_active)
                        <span class="badge-green">Активен</span>
                        @else
                        <span class="badge-gray">Скрыт</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.products.edit', $product) }}" class="p-2 text-gray-400 hover:text-orange-400 transition-colors rounded-lg hover:bg-[#1e1e2e]">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Удалить товар?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-400 transition-colors rounded-lg hover:bg-red-500/10">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-gray-600 py-10">Товаров нет. <a href="{{ route('admin.products.create') }}" class="text-orange-400 hover:underline">Добавить первый</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div class="px-6 py-4 border-t border-[#1e1e2e]">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
