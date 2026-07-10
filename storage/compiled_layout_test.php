<!DOCTYPE html>
<html lang="ru" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    
    <title><?php echo $__env->yieldContent('title', config('app.name')); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('description', 'Аренда оборудования для мероприятий — палатки, столы, стулья, лавки. Быстрая доставка, выгодные тарифы.'); ?>">
    <meta name="keywords" content="<?php echo $__env->yieldContent('keywords', 'аренда палаток, аренда мебели, аренда оборудования для мероприятий'); ?>">
    <link rel="canonical" href="<?php echo $__env->yieldContent('canonical', url()->current()); ?>">

    
    <meta property="og:title" content="<?php echo $__env->yieldContent('og_title', config('app.name')); ?>">
    <meta property="og:description" content="<?php echo $__env->yieldContent('og_description', 'Аренда оборудования для мероприятий'); ?>">
    <meta property="og:type" content="<?php echo $__env->yieldContent('og_type', 'website'); ?>">
    <meta property="og:url" content="<?php echo e(url()->current()); ?>">
    <meta property="og:image" content="<?php echo $__env->yieldContent('og_image', asset('img/og-image.jpg')); ?>">
    <meta property="og:locale" content="ru_RU">
    <meta name="twitter:card" content="summary_large_image">

    
    <?php echo $__env->yieldPushContent('structured_data'); ?>

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('favicon.svg')); ?>">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="min-h-screen" style="background:#080810">


<header class="glass sticky top-0 z-50 border-b border-[#1e1e2e]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            
            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-xl bg-orange-500 flex items-center justify-center shadow-lg group-hover:bg-orange-400 transition-colors">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                        <polyline stroke-linecap="round" stroke-linejoin="round" points="9 22 9 12 15 12 15 22"/>
                    </svg>
                </div>
                <span class="text-white font-bold text-xl tracking-tight">Рент<span class="text-orange-500">Про</span></span>
            </a>

            
            <nav class="hidden md:flex items-center gap-8">
                <a href="<?php echo e(route('home')); ?>" class="nav-link <?php echo e(request()->routeIs('home') ? 'text-white' : ''); ?>">Главная</a>
                <a href="<?php echo e(route('catalog')); ?>" class="nav-link <?php echo e(request()->routeIs('catalog*', 'product*') ? 'text-white' : ''); ?>">Каталог</a>
            </nav>

            
            <div class="flex items-center gap-4">
                
                <a href="<?php echo e(route('cart')); ?>" class="relative p-2 text-gray-400 hover:text-white transition-colors group">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.932-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                    </svg>
                    <?php $cartCount = collect(session('cart', []))->sum('quantity'); ?>
                    <span class="cart-count absolute -top-1 -right-1 w-5 h-5 bg-orange-500 text-white text-xs font-bold rounded-full flex items-center justify-center <?php echo e($cartCount > 0 ? '' : 'hidden'); ?>"><?php echo e($cartCount); ?></span>
                </a>

                <a href="<?php echo e(route('catalog')); ?>" class="hidden md:inline-flex btn-primary text-sm py-2 px-4">
                    Арендовать
                </a>

                
                <button id="mobile-menu-btn" class="md:hidden p-2 text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    
    <div id="mobile-menu" class="hidden md:hidden border-t border-[#1e1e2e] px-4 py-4 space-y-3">
        <a href="<?php echo e(route('home')); ?>" class="block nav-link py-2">Главная</a>
        <a href="<?php echo e(route('catalog')); ?>" class="block nav-link py-2">Каталог</a>
        <a href="<?php echo e(route('cart')); ?>" class="block nav-link py-2">Корзина (<?php echo e($cartCount); ?>)</a>
    </div>
</header>


<?php if(session('success')): ?>
    <div id="flash-success" class="fixed top-20 right-4 z-50 bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 px-5 py-3 rounded-xl backdrop-blur-sm flex items-center gap-3 shadow-lg max-w-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div id="flash-error" class="fixed top-20 right-4 z-50 bg-red-500/20 border border-red-500/30 text-red-400 px-5 py-3 rounded-xl backdrop-blur-sm flex items-center gap-3 shadow-lg max-w-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        <?php echo e(session('error')); ?>

    </div>
<?php endif; ?>


<main>
    <?php echo $__env->yieldContent('content'); ?>
</main>


<footer class="mt-24 border-t border-[#1e1e2e]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            
            <div>
                <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3 mb-4">
                    <div class="w-9 h-9 rounded-xl bg-orange-500 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <span class="text-white font-bold text-xl">Рент<span class="text-orange-500">Про</span></span>
                </a>
                <p class="text-gray-500 text-sm leading-relaxed">Аренда оборудования для мероприятий любого масштаба. Работаем быстро и профессионально.</p>
            </div>

            
            <div>
                <h3 class="text-white font-semibold mb-4">Навигация</h3>
                <ul class="space-y-2">
                    <li><a href="<?php echo e(route('home')); ?>" class="text-gray-500 hover:text-orange-400 text-sm transition-colors">Главная</a></li>
                    <li><a href="<?php echo e(route('catalog')); ?>" class="text-gray-500 hover:text-orange-400 text-sm transition-colors">Каталог аренды</a></li>
                    <li><a href="<?php echo e(route('cart')); ?>" class="text-gray-500 hover:text-orange-400 text-sm transition-colors">Корзина</a></li>
                </ul>
            </div>

            
            <div>
                <h3 class="text-white font-semibold mb-4">Контакты</h3>
                <ul class="space-y-3">
                    <?php
                        $phone = \App\Models\Setting::get('phone', '+7 (999) 000-00-00');
                        $email = \App\Models\Setting::get('email', '');
                        $telegram = \App\Models\Setting::get('telegram', '');
                        $whatsapp = \App\Models\Setting::get('whatsapp', '');
                    ?>
                    <?php if($phone): ?>
                    <li>
                        <a href="tel:<?php echo e(preg_replace('/[^+\d]/', '', $phone)); ?>" class="flex items-center gap-3 text-gray-400 hover:text-white transition-colors text-sm">
                            <span class="w-8 h-8 rounded-lg bg-[#1e1e2e] flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </span>
                            <?php echo e($phone); ?>

                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if($email): ?>
                    <li>
                        <a href="mailto:<?php echo e($email); ?>" class="flex items-center gap-3 text-gray-400 hover:text-white transition-colors text-sm">
                            <span class="w-8 h-8 rounded-lg bg-[#1e1e2e] flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            <?php echo e($email); ?>

                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if($telegram): ?>
                    <li>
                        <a href="https://t.me/<?php echo e(ltrim($telegram, '@')); ?>" target="_blank" class="flex items-center gap-3 text-gray-400 hover:text-white transition-colors text-sm">
                            <span class="w-8 h-8 rounded-lg bg-[#1e1e2e] flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-blue-400" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.447 1.394c-.16.16-.295.295-.605.295l.213-3.053 5.56-5.023c.242-.213-.054-.333-.373-.12l-6.869 4.326-2.96-.924c-.643-.203-.657-.643.136-.953l11.57-4.461c.537-.194 1.006.131.829.941z"/></svg>
                            </span>
                            Telegram
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-[#1e1e2e] flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-gray-600 text-sm">© <?php echo e(date('Y')); ?> РентПро. Все права защищены.</p>
            <a href="<?php echo e(route('sitemap')); ?>" class="text-gray-600 hover:text-gray-400 text-xs transition-colors">Sitemap</a>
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

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
