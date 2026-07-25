@extends('layouts.app')

@section('title', $title . ' — AdminRental')
@section('description', $title . ' — AdminRental, прокат оборудования для съёмочных площадок.')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8">
        <a href="{{ route('home') }}" class="hover:text-orange-400 transition-colors">Главная</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-300">{{ $title }}</span>
    </nav>

    <article class="rounded-2xl border border-[#1e1e2e] bg-[#0d0d16] p-6 sm:p-10">
        <header class="mb-8 pb-6 border-b border-[#1e1e2e]">
            <p class="text-orange-500 text-xs font-semibold tracking-[0.18em] uppercase mb-3">Юридическая информация</p>
            <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">{{ $title }}</h1>
            @if(!empty($updated))
            <p class="text-gray-500 text-sm mt-3">Дата публикации: {{ $updated }}</p>
            @endif
        </header>

        <div class="legal-doc text-gray-400 text-[15px] leading-[1.85]">
            {!! $body !!}
        </div>
    </article>

    <div class="mt-8 flex flex-wrap gap-4 text-sm">
        <a href="{{ route('privacy') }}" class="text-gray-500 hover:text-orange-400 transition-colors">Политика конфиденциальности</a>
        <a href="{{ route('personal-data') }}" class="text-gray-500 hover:text-orange-400 transition-colors">Согласие на ПДн</a>
        <a href="{{ route('terms') }}" class="text-gray-500 hover:text-orange-400 transition-colors">Условия аренды</a>
    </div>
</section>

@push('styles')
<style>
.legal-doc h2 {
    color: #fff;
    font-size: 1.125rem;
    font-weight: 700;
    margin: 2rem 0 0.75rem;
}
.legal-doc p { margin: 0 0 0.85rem; }
.legal-doc ul {
    list-style: disc;
    padding-left: 1.25rem;
    margin: 0 0 1rem;
}
.legal-doc li { margin-bottom: 0.4rem; }
.legal-doc a {
    color: #fb923c;
    text-decoration: underline;
    text-underline-offset: 2px;
}
.legal-doc a:hover { color: #fdba74; }
</style>
@endpush
@endsection
