@extends('layouts.app')

@section('title', $title . ' — AdminRental')
@section('description', $title . ' AdminRental — прокат оборудования для съёмочных площадок.')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8">
        <a href="{{ route('home') }}" class="hover:text-orange-400 transition-colors">Главная</a>
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-300">{{ $title }}</span>
    </nav>

    <h1 class="text-3xl sm:text-4xl font-black text-white mb-8">{{ $title }}</h1>
    <div class="text-gray-400 text-[15px] leading-[1.85] whitespace-pre-line">{{ $body }}</div>
</section>
@endsection
