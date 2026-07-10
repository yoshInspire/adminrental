@extends('layouts.app')

@section('title', $settings['meta_title'])
@section('description', $settings['meta_description'])
@section('og_title', $settings['meta_title'])
@section('og_description', $settings['meta_description'])

@push('structured_data')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "LocalBusiness",
  "name": "{{ $settings['company_name'] }}",
  "description": "{{ $settings['company_tagline'] }}",
  "telephone": "{{ $settings['phone'] }}",
  "email": "{{ $settings['email'] }}",
  "url": "{{ url('/') }}"
}
</script>
@endpush

@section('content')
{{-- ============================
     HERO SECTION
     ============================ --}}
<section class="hero-bg grid-pattern relative overflow-hidden">
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-32">
        <div class="max-w-3xl">
            {{-- Badge --}}
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-orange-500/10 border border-orange-500/20 text-orange-400 text-sm font-medium mb-8">
                <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
                Прокат оборудования для съёмочных площадок
            </div>

            <h1 class="text-5xl sm:text-6xl md:text-7xl font-black text-white leading-[1.05] mb-6">
                Всё для<br>
                <span class="glow-text">вашей съёмки</span>
            </h1>

            <p class="text-xl text-gray-400 leading-relaxed mb-10 max-w-xl">
                {{ $settings['company_about'] }}
            </p>

            <div class="flex flex-wrap gap-4">
                <a href="{{ route('catalog') }}" class="btn-primary text-base px-8 py-4">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                    Смотреть каталог
                </a>
                <a href="tel:{{ preg_replace('/[^+\d]/', '', $settings['phone']) }}" class="btn-outline text-base px-8 py-4">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    Позвонить
                </a>
            </div>
        </div>

        {{-- Stats --}}
        <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach([['200+', 'позиций в каталоге'], ['5 лет', 'на рынке'], ['1000+', 'съёмочных дней'], ['24/7', 'на связи']] as $stat)
            <div class="card p-5">
                <div class="text-3xl font-black text-orange-500 mb-1">{{ $stat[0] }}</div>
                <div class="text-gray-500 text-sm">{{ $stat[1] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Decorative --}}
    <div class="absolute top-0 right-0 w-1/2 h-full pointer-events-none opacity-40">
        <div class="absolute top-20 right-10 w-72 h-72 rounded-full" style="background: radial-gradient(circle, rgba(249,115,22,0.2) 0%, transparent 70%)"></div>
        <div class="absolute bottom-20 right-40 w-48 h-48 rounded-full" style="background: radial-gradient(circle, rgba(139,92,246,0.15) 0%, transparent 70%)"></div>
    </div>
</section>

{{-- ============================
     CATEGORIES SECTION
     ============================ --}}
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
            <div>
                <p class="text-orange-500 text-sm font-semibold uppercase tracking-widest mb-3">Ассортимент</p>
                <h2 class="section-title">Категории оборудования</h2>
            </div>
            <a href="{{ route('catalog') }}" class="hidden md:flex items-center gap-2 text-gray-400 hover:text-orange-400 transition-colors text-sm font-medium">
                Весь каталог
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach($categories as $cat)
            <a href="{{ route('catalog', ['category' => $cat->slug]) }}" class="card p-6 text-center group cursor-pointer">
                <div class="w-12 h-12 rounded-xl bg-orange-500/10 border border-orange-500/20 flex items-center justify-center mx-auto mb-4 group-hover:bg-orange-500/20 transition-colors text-2xl">
                    {{ $cat->icon ?: '📦' }}
                </div>
                <div class="text-white font-semibold text-sm mb-1">{{ $cat->name }}</div>
                <div class="text-gray-500 text-xs">{{ $cat->active_products_count }} позиций</div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================
     FEATURED PRODUCTS
     ============================ --}}
<section class="py-20 bg-[#0a0a12]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
            <div>
                <p class="text-orange-500 text-sm font-semibold uppercase tracking-widest mb-3">Популярное</p>
                <h2 class="section-title">Топ позиций аренды</h2>
            </div>
            <a href="{{ route('catalog') }}" class="hidden md:flex items-center gap-2 text-gray-400 hover:text-orange-400 transition-colors text-sm font-medium">
                Все позиции
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredProducts as $product)
            @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>

        <div class="text-center mt-10 md:hidden">
            <a href="{{ route('catalog') }}" class="btn-outline">Смотреть всё</a>
        </div>
    </div>
</section>

{{-- ============================
     HOW IT WORKS
     ============================ --}}
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <p class="text-orange-500 text-sm font-semibold uppercase tracking-widest mb-3">Просто и удобно</p>
            <h2 class="section-title">Как оформить аренду</h2>
        </div>

        @php
        $steps = [
            ['01', 'Выберите оборудование', 'Найдите нужные позиции в каталоге под задачи вашей съёмки', '&#127909;'],
            ['02', 'Добавьте в корзину', 'Укажите количество и срок аренды — цена пересчитается автоматически', '&#128722;'],
            ['03', 'Оформите заявку', 'Укажите даты съёмки, адрес площадки и контактные данные', '&#128221;'],
            ['04', 'Получите оборудование', 'Привезём и заберём сами — вы сосредоточены на съёмке', '&#9989;'],
        ];
        @endphp
        <div class="flex flex-col md:flex-row items-stretch gap-4">
            @foreach($steps as $step)
                <div class="card p-6 flex flex-col flex-1">
                    <div class="text-4xl mb-4">{!! $step[3] !!}</div>
                    <div class="text-orange-500 text-xs font-bold uppercase tracking-widest mb-2">Шаг {{ $step[0] }}</div>
                    <h3 class="text-white font-bold text-lg mb-2">{{ $step[1] }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mt-auto">{{ $step[2] }}</p>
                </div>
                @if(!$loop->last)
                <div class="hidden md:flex items-center justify-center flex-shrink-0 text-orange-500/40">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

{{-- ============================
     CONTACTS CTA
     ============================ --}}
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl overflow-hidden" style="background: linear-gradient(135deg, #1a0a00 0%, #0f0f1a 50%, #0a0a1a 100%); border: 1px solid rgba(249,115,22,0.2);">
            <div class="absolute inset-0" style="background: radial-gradient(ellipse 60% 80% at 30% 50%, rgba(249,115,22,0.1) 0%, transparent 70%)"></div>
            <div class="relative z-10 px-8 md:px-16 py-16 flex flex-col md:flex-row items-center justify-between gap-10">
                <div>
                    <h2 class="text-4xl md:text-5xl font-black text-white mb-4">Есть вопросы?<br><span class="text-orange-500">Позвоните нам!</span></h2>
                    <p class="text-gray-400 text-lg max-w-md">Подберём оборудование под задачи вашего проекта, рассчитаем стоимость и организуем доставку на площадку.</p>
                </div>
                <div class="flex flex-col gap-4 items-start md:items-end">
                    @if($settings['phone'])
                    <a href="tel:{{ preg_replace('/[^+\d]/', '', $settings['phone']) }}" class="btn-primary text-lg px-10 py-5">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ $settings['phone'] }}
                    </a>
                    @endif
                    @if($settings['telegram'])
                    <a href="https://t.me/{{ ltrim($settings['telegram'], '@') }}" target="_blank" class="btn-outline">
                        Написать в Telegram
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
