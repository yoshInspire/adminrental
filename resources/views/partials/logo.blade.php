@props([
    'href' => null,
    'size' => 'h-10',
    'showText' => true,
    'textSize' => 'text-xl',
])

<a href="{{ $href ?? route('home') }}" {{ $attributes->merge(['class' => 'flex items-center gap-3 group']) }}>
    <img
        src="{{ asset('img/logo.svg') }}"
        alt="{{ config('app.name') }}"
        class="{{ $size }} w-auto object-contain flex-shrink-0"
    >
    @if($showText)
        <span class="text-white font-bold {{ $textSize }} tracking-tight">
            Admin<span class="text-orange-500">Rental</span>
        </span>
    @endif
</a>
