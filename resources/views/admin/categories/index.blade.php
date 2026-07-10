@extends('layouts.admin')
@section('title', 'Категории')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Existing categories --}}
    <div class="card overflow-hidden">
        <div class="px-6 py-4 border-b border-[#1e1e2e]">
            <h2 class="text-white font-bold">Категории ({{ $categories->count() }})</h2>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Иконка</th>
                    <th>Название</th>
                    <th>Товаров</th>
                    <th>Статус</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td class="text-2xl">{{ $cat->icon ?: '📦' }}</td>
                    <td class="text-white font-medium">{{ $cat->name }}</td>
                    <td class="text-gray-400">{{ $cat->products_count }}</td>
                    <td>
                        @if($cat->is_active)
                        <span class="badge-green">Активна</span>
                        @else
                        <span class="badge-gray">Скрыта</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            <button onclick="editCategory({{ $cat->id }}, '{{ addslashes($cat->name) }}', '{{ $cat->icon }}', {{ $cat->sort_order }}, {{ $cat->is_active ? 1 : 0 }})"
                                    class="p-1.5 text-gray-400 hover:text-orange-400 rounded-lg hover:bg-[#1e1e2e] transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            @if($cat->products_count == 0)
                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Удалить категорию?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 text-gray-400 hover:text-red-400 rounded-lg hover:bg-red-500/10 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-gray-600 py-8">Категорий пока нет</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Add / Edit form --}}
    <div class="card p-6">
        <h2 id="form-title" class="text-white font-bold mb-5">Добавить категорию</h2>
        <form id="category-form" action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">
            <input type="hidden" name="category_id" id="form-category-id" value="">

            <div class="space-y-4">
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Название <span class="text-orange-500">*</span></label>
                    <input type="text" name="name" id="field-name" class="input-field" required placeholder="Палатки">
                </div>
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Иконка (эмодзи)</label>
                    <input type="text" name="icon" id="field-icon" class="input-field" placeholder="⛺">
                </div>
                <div>
                    <label class="block text-gray-400 text-sm mb-2">Порядок</label>
                    <input type="number" name="sort_order" id="field-sort" class="input-field" value="0">
                </div>
                <div class="flex items-center gap-3">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="field-active" value="1" checked class="w-4 h-4 accent-orange-500">
                    <label for="field-active" class="text-gray-300 text-sm cursor-pointer">Активна</label>
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit" class="btn-primary text-sm py-2.5 px-5">Сохранить</button>
                <button type="button" onclick="resetForm()" class="btn-outline text-sm py-2.5 px-5">Отмена</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function editCategory(id, name, icon, sort, active) {
    document.getElementById('form-title').textContent = 'Редактировать категорию';
    document.getElementById('form-method').value = 'PUT';
    document.getElementById('category-form').action = '/admin/categories/' + id;
    document.getElementById('field-name').value = name;
    document.getElementById('field-icon').value = icon;
    document.getElementById('field-sort').value = sort;
    document.getElementById('field-active').checked = !!active;
}

function resetForm() {
    document.getElementById('form-title').textContent = 'Добавить категорию';
    document.getElementById('form-method').value = 'POST';
    document.getElementById('category-form').action = '{{ route("admin.categories.store") }}';
    document.getElementById('category-form').reset();
}
</script>
@endpush
@endsection
