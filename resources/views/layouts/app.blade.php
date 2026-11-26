<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Геймер.ру') }}</title>
    <!-- Твой CSS -->
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>
    <!-- Верхняя панель -->
    <div class="bg-dark text-white py-2 mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <a href="{{ route('products.index', auth()->user()->username) }}" class="text-white text-decoration-none fs-5">
                    🛒 Геймер.ру
                </a>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-light">Все продавцы</a>
                <span>
                    Вы вошли как: <strong>{{ Auth::user()->name }}</strong>
                    @if(Auth::user()->is_admin) <span class="badge bg-danger">Админ</span> @endif
                </span>
                <a href="{{ route('products.index', auth()->user()->username) }}" class="btn btn-sm btn-outline-light">Мои товары</a>
                <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-light">Профиль</a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">Выйти</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Основной контент -->
    <main class="container my-5">
        {{ $slot }}
    </main>
</body>
</html>