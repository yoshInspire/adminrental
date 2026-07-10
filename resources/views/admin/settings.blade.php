@extends('layouts.admin')
@section('title', 'Настройки сайта')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="space-y-5">
            <div class="card p-6">
                <h2 class="text-white font-bold mb-5">Информация о компании</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Название компании <span class="text-orange-500">*</span></label>
                        <input type="text" name="company_name" value="{{ $settings['company_name'] }}" class="input-field" required>
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Слоган</label>
                        <input type="text" name="company_tagline" value="{{ $settings['company_tagline'] }}" class="input-field">
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">О компании (текст на главной)</label>
                        <textarea name="company_about" rows="4" class="input-field resize-none">{{ $settings['company_about'] }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="text-white font-bold mb-5">Контакты</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Телефон</label>
                        <input type="text" name="phone" value="{{ $settings['phone'] }}" class="input-field" placeholder="+7 (999) 000-00-00">
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Telegram (username без @)</label>
                        <input type="text" name="telegram" value="{{ $settings['telegram'] }}" class="input-field" placeholder="rentpro">
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">WhatsApp (номер)</label>
                        <input type="text" name="whatsapp" value="{{ $settings['whatsapp'] }}" class="input-field" placeholder="+79990000000">
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Email</label>
                        <input type="email" name="email" value="{{ $settings['email'] }}" class="input-field">
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-5">
            <div class="card p-6">
                <h2 class="text-white font-bold mb-5">SEO — Главная страница</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Meta Title</label>
                        <input type="text" name="meta_title" value="{{ $settings['meta_title'] }}" class="input-field" maxlength="255">
                        <p class="text-gray-600 text-xs mt-1">Рекомендуется 50-60 символов</p>
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Meta Description</label>
                        <textarea name="meta_description" rows="3" class="input-field resize-none" maxlength="500">{{ $settings['meta_description'] }}</textarea>
                        <p class="text-gray-600 text-xs mt-1">Рекомендуется 150-160 символов</p>
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="text-white font-bold mb-5">SEO — Страница каталога</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Meta Title</label>
                        <input type="text" name="catalog_meta_title" value="{{ $settings['catalog_meta_title'] }}" class="input-field" maxlength="255">
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Meta Description</label>
                        <textarea name="catalog_meta_description" rows="3" class="input-field resize-none" maxlength="500">{{ $settings['catalog_meta_description'] }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card p-5 flex items-center justify-between">
                <div>
                    <p class="text-white font-medium text-sm">Пароль администратора</p>
                    <p class="text-gray-500 text-xs mt-0.5">Стандартный: admin123</p>
                </div>
                <button type="button" class="btn-outline text-xs py-2 px-4" onclick="alert('Смените пароль в .env файле: APP_ADMIN_PASSWORD')">Сменить</button>
            </div>
        </div>
    </div>

    <div class="mt-6">
        <button type="submit" class="btn-primary px-8">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Сохранить настройки
        </button>
    </div>
</form>
@endsection
