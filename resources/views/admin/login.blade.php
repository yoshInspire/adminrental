<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в панель управления — AdminRental</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center" style="background:#080810">
    <div class="w-full max-w-sm px-4">
        <div class="flex flex-col items-center mb-8">
            @include('partials.logo', [
                'href' => route('home'),
                'size' => 'h-16',
                'textSize' => 'text-2xl',
                'class' => 'flex-col gap-2',
            ])
            <p class="text-gray-500 text-sm mt-2">Панель управления</p>
        </div>

        <div class="card p-6">
            <form action="{{ route('admin.login.post') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-400 text-sm mb-2">Логин</label>
                    <input type="text" name="login" value="{{ old('login') }}" autofocus
                           class="input-field {{ $errors->has('login') ? 'border-red-500' : '' }}"
                           placeholder="Логин" autocomplete="username" required>
                    @error('login')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 text-sm mb-2">Пароль</label>
                    <input type="password" name="password"
                           class="input-field {{ $errors->has('password') ? 'border-red-500' : '' }}"
                           placeholder="Пароль" autocomplete="current-password" required>
                    @error('password')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="btn-primary w-full justify-center">
                    Войти
                </button>
            </form>
        </div>
    </div>
</body>
</html>
