<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Все продавцы - Геймер.ру</title>
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>

<div class="bg-dark text-white py-2 mb-4">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <a href="{{ route('products.index', auth()->user()->username) }}" class="text-white text-decoration-none fs-5">
                🛒 Геймер.ру
            </a>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span>Вы вошли как: <strong>{{ Auth::user()->name }}</strong></span>
            <a href="{{ route('friends.index') }}" class="btn btn-sm btn-outline-light position-relative">
                🔔
                @if(Auth::user()->unreadNotifications->count() > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ Auth::user()->unreadNotifications->count() }}
                    </span>
                @endif
            </a>
            <a href="{{ route('products.index', auth()->user()->username) }}" class="btn btn-sm btn-outline-light">Мои товары</a>
            <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-light">Профиль</a>
            @if(Auth::user()->is_admin)
                <a href="{{ route('products.trashed') }}" class="btn btn-sm btn-warning">Корзина</a>
            @endif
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
                    <div class="card-body d-flex flex-column">
                        {{-- верхняя часть: Никнейм, Счётчики и Кнопка подписки --}}
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h4 class="card-title mb-1">{{ $user->name }}</h4>
                                <p class="text-muted small mb-2">
                                    Никнейм: <code>{{ $user->username }}</code>
                                    @if($user->is_admin)
                                        <span class="badge bg-danger ms-1">Админ</span>
                                    @endif
                                </p>
                                
                                {{-- счётчики в виде смайликов с подсказками --}}
                                <div class="d-flex gap-2 mt-2">
                                    <span class="badge bg-secondary fs-6 py-2 px-3" title="Партнёры: {{ $user->partners_count }}">
                                        🤝 {{ $user->partners_count }}
                                    </span>
                                    <span class="badge bg-secondary fs-6 py-2 px-3" title="Подписчики: {{ $user->subscribers_count }}">
                                        👥 {{ $user->subscribers_count }}
                                    </span>
                                </div>
                            </div>

                            {{-- кнопка подписки справа сверху --}}
                            @auth
                                @if($user->id !== auth()->id())
                                    @php $status = $subscriptions[$user->id] ?? null; @endphp
                                    <div class="ms-2">
                                        @if($status === 'partner' || $status === 'subscribed')
                                            <form action="{{ route('friends.destroy', $user) }}" method="POST" class="m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Отписаться">
                                                    ❌
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('friends.store', $user) }}" method="POST" class="m-0">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-primary" title="Подписаться">
                                                    ➕
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            @endauth
                        </div>

                        @php
                            $count = $user->products_count;
                            $mod10 = $count % 10;
                            $mod100 = $count % 100;
                            if ($mod10 == 1 && $mod100 != 11) {
                                $word = 'товар';
                            } elseif ($mod10 >= 2 && $mod10 <= 4 && ($mod100 < 10 || $mod100 >= 20)) {
                                $word = 'товара';
                            } else {
                                $word = 'товаров';
                            }
                        @endphp
                        
                        <p class="mb-3">
                            <strong>{{ $count }}</strong> {{ $word }} на витрине
                        </p>

                        {{-- превью товаров --}}
                        <div class="d-flex gap-2 mb-4 flex-wrap">
                            @forelse($user->products as $product)
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->title }}"
                                         title="{{ $product->title }}"
                                         class="rounded border"
                                         style="width: 64px; height: 64px; object-fit: cover;">
                                @else
                                    <div class="rounded border bg-light d-flex align-items-center justify-content-center text-muted"
                                         title="{{ $product->title }} (нет фото)"
                                         style="width: 64px; height: 64px; font-size: 11px;">
                                        Нет фото
                                    </div>
                                @endif
                            @empty
                                <div class="text-muted small">Товаров пока нет</div>
                            @endforelse

                            @if($user->products_count > 3)
                                <div class="rounded border bg-secondary text-white d-flex align-items-center justify-content-center fw-bold"
                                     title="Ещё {{ $user->products_count - 3 }} товаров"
                                     style="width: 64px; height: 64px; font-size: 14px;">
                                    +{{ $user->products_count - 3 }}
                                </div>
                            @endif
                        </div>

                        {{-- нижняя кнопка перехода к товарам --}}
                        <div class="mt-auto">
                            <a href="{{ route('products.index', $user->username) }}" class="btn btn-primary w-100">
                                Перейти к товарам
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

</body>
</html>