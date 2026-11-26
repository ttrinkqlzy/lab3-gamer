<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Все продавцы - Геймер.ру</title>
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>

<!-- Верхняя панель (копируем из других файлов) -->
<div class="bg-dark text-white py-2 mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <a href="{{ route('products.index', auth()->user()->username) }}" class="text-white text-decoration-none fs-5">
                🛒 Геймер.ру
            </a>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span>Вы вошли как: <strong>{{ Auth::user()->name }}</strong></span>
            <a href="{{ route('products.index', auth()->user()->username) }}" class="btn btn-sm btn-outline-light">Мои товары</a>
            <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-light">Профиль</a>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">Выйти</button>
            </form>
        </div>
    </div>
</div>

<div class="container my-5">
    <h1 class="page-title mb-4">Продавцы на маркетплейсе</h1>
    <p class="text-muted mb-4">Выберите бренд, чтобы перейти на его витрину.</p>

    <div class="row g-4">
        @foreach($users as $user)
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center d-flex flex-column">
                        <h4 class="card-title">{{ $user->name }}</h4>
                        <p class="text-muted small mb-4">Никнейм: <code>{{ $user->username }}</code></p>
                        
                        <a href="{{ route('products.index', $user->username) }}" class="btn btn-primary mt-auto">
                            Перейти к товарам
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

</body>
</html>