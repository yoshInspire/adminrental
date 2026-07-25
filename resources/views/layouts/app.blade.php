<!DOCTYPE html>
<html lang="ru" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO --}}
    <title>@yield('title', config('app.name'))</title>
    <meta name="description" content="@yield('description', 'Прокат оборудования для съёмочных площадок — шатры, столы, стулья, лавки. Доставка на площадку, гибкие тарифы.')">
    <meta name="keywords" content="@yield('keywords', 'прокат оборудования для съёмок, аренда для съёмочной площадки, реквизит аренда, шатры для съёмок')">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('og_title', config('app.name'))">
    <meta property="og:description" content="@yield('og_description', 'Прокат оборудования для съёмочных площадок')">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('img/og-image.jpg'))">
    <meta property="og:locale" content="ru_RU">
    <meta name="twitter:card" content="summary_large_image">

    {{-- Structured data --}}
    @stack('structured_data')

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="min-h-screen" style="background:#080810">

{{-- Header --}}
<header class="glass sticky top-0 z-50 border-b border-[#1e1e2e]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            @include('partials.logo')

            {{-- Desktop Nav --}}
            <nav class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'text-white' : '' }}">Главная</a>
                <a href="{{ route('catalog') }}" class="nav-link {{ request()->routeIs('catalog*', 'product*') ? 'text-white' : '' }}">Каталог</a>
            </nav>

            {{-- Actions --}}
            <div class="flex items-center gap-4">
                {{-- Cart --}}
                <a href="{{ route('cart') }}" class="relative p-2 text-gray-400 hover:text-white transition-colors group">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.932-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                    </svg>
                    @php $cartCount = collect(session('cart', []))->sum('quantity'); @endphp
                    <span class="cart-count absolute -top-1 -right-1 w-5 h-5 bg-orange-500 text-white text-xs font-bold rounded-full flex items-center justify-center {{ $cartCount > 0 ? '' : 'hidden' }}">{{ $cartCount }}</span>
                </a>

                <a href="{{ route('catalog') }}" class="hidden md:inline-flex btn-primary text-sm py-2 px-4">
                    Арендовать
                </a>

                {{-- Mobile menu --}}
                <button id="mobile-menu-btn" class="md:hidden p-2 text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="hidden md:hidden border-t border-[#1e1e2e] px-4 py-4 space-y-3">
        <a href="{{ route('home') }}" class="block nav-link py-2">Главная</a>
        <a href="{{ route('catalog') }}" class="block nav-link py-2">Каталог</a>
        <a href="{{ route('cart') }}" class="block nav-link py-2">Корзина ({{ $cartCount }})</a>
    </div>
</header>

{{-- Flash messages --}}
@if(session('success'))
    <div id="flash-success" class="fixed top-20 right-4 z-50 bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 px-5 py-3 rounded-xl backdrop-blur-sm flex items-center gap-3 shadow-lg max-w-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div id="flash-error" class="fixed top-20 right-4 z-50 bg-red-500/20 border border-red-500/30 text-red-400 px-5 py-3 rounded-xl backdrop-blur-sm flex items-center gap-3 shadow-lg max-w-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        {{ session('error') }}
    </div>
@endif

{{-- Main Content --}}
<main>
    @yield('content')
</main>

{{-- Footer --}}
<footer class="mt-24 border-t border-[#1e1e2e]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            {{-- Brand --}}
            <div>
                @include('partials.logo', ['class' => 'mb-4'])
                <p class="text-gray-500 text-sm leading-relaxed">{{ \App\Models\Setting::get('company_tagline', 'Прокат оборудования для кино- и телесъёмок') }}. Доставляем на площадку, забираем после съёмки.</p>
            </div>

            {{-- Navigation --}}
            <div>
                <h3 class="text-white font-semibold mb-4">Навигация</h3>
                <ul class="space-y-2">
                    <li><a href="{{ route('home') }}" class="text-gray-500 hover:text-orange-400 text-sm transition-colors">Главная</a></li>
                    <li><a href="{{ route('catalog') }}" class="text-gray-500 hover:text-orange-400 text-sm transition-colors">Каталог аренды</a></li>
                    <li><a href="{{ route('cart') }}" class="text-gray-500 hover:text-orange-400 text-sm transition-colors">Корзина</a></li>
                    <li><a href="{{ route('terms') }}" class="text-gray-500 hover:text-orange-400 text-sm transition-colors">Условия аренды</a></li>
                    <li><a href="{{ route('privacy') }}" class="text-gray-500 hover:text-orange-400 text-sm transition-colors">Конфиденциальность</a></li>
                </ul>
            </div>

            {{-- Contacts --}}
            <div>
                <h3 class="text-white font-semibold mb-4">Контакты</h3>
                <ul class="space-y-3">
                    @php
                        $phone = \App\Models\Setting::get('phone', '+7 (999) 000-00-00');
                        $email = \App\Models\Setting::get('email', '');
                        $telegram = \App\Models\Setting::get('telegram', '');
                        $whatsapp = \App\Models\Setting::get('whatsapp', '');
                    @endphp
                    @if($phone)
                    <li>
                        <a href="tel:{{ preg_replace('/[^+\d]/', '', $phone) }}" class="flex items-center gap-3 text-gray-400 hover:text-white transition-colors text-sm">
                            <span class="w-8 h-8 rounded-lg bg-[#1e1e2e] flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </span>
                            {{ $phone }}
                        </a>
                    </li>
                    @endif
                    @if($email)
                    <li>
                        <a href="mailto:{{ $email }}" class="flex items-center gap-3 text-gray-400 hover:text-white transition-colors text-sm">
                            <span class="w-8 h-8 rounded-lg bg-[#1e1e2e] flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            {{ $email }}
                        </a>
                    </li>
                    @endif
                    @if($telegram)
                    <li>
                        <a href="https://t.me/{{ ltrim($telegram, '@') }}" target="_blank" class="flex items-center gap-3 text-gray-400 hover:text-white transition-colors text-sm">
                            <span class="w-8 h-8 rounded-lg bg-[#1e1e2e] flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-blue-400" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.447 1.394c-.16.16-.295.295-.605.295l.213-3.053 5.56-5.023c.242-.213-.054-.333-.373-.12l-6.869 4.326-2.96-.924c-.643-.203-.657-.643.136-.953l11.57-4.461c.537-.194 1.006.131.829.941z"/></svg>
                            </span>
                            Telegram
                        </a>
                    </li>
                    @endif
                    @if($whatsapp)
                    <li>
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $whatsapp) }}" target="_blank" class="flex items-center gap-3 text-gray-400 hover:text-white transition-colors text-sm">
                            <span class="w-8 h-8 rounded-lg bg-[#1e1e2e] flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-green-500" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </span>
                            WhatsApp
                        </a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-[#1e1e2e] flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-gray-600 text-sm">© {{ date('Y') }} AdminRental. Все права защищены.</p>
            <div class="flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('privacy') }}" class="text-gray-600 hover:text-gray-400 text-xs transition-colors">Политика конфиденциальности</a>
                <a href="{{ route('personal-data') }}" class="text-gray-600 hover:text-gray-400 text-xs transition-colors">Согласие на ПДн</a>
                <a href="{{ route('terms') }}" class="text-gray-600 hover:text-gray-400 text-xs transition-colors">Условия аренды</a>
                <a href="{{ route('sitemap') }}" class="text-gray-600 hover:text-gray-400 text-xs transition-colors">Sitemap</a>
            </div>
        </div>
    </div>
</footer>

<script>
// Mobile menu toggle
document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
    document.getElementById('mobile-menu').classList.toggle('hidden');
});

// Auto-dismiss flash messages
setTimeout(() => {
    ['flash-success', 'flash-error'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.style.opacity = '0', el.style.transition = 'opacity 0.5s', setTimeout(() => el.remove(), 500);
    });
}, 4000);
</script>

@stack('scripts')
</body>
</html>
