<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Геймер.ру - Товары</title>
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>
<div class="bg-dark text-white py-2 mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            Вы вошли как: <strong>{{ Auth::user()->name }}</strong> 
            @if(Auth::user()->is_admin) <span class="badge bg-danger">Админ</span> @endif
        </div>
        <a href="{{ route('products.feed') }}" class="btn btn-sm btn-outline-light">Лента</a>
        <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-light">Все продавцы</a>
        <div class="d-flex gap-2">
            <a href="{{ route('friends.index') }}" class="btn btn-sm btn-outline-light position-relative">
                🔔
                @if(Auth::user()->unreadNotifications->count() > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ Auth::user()->unreadNotifications->count() }}
                    </span>
                @endif
            </a>
            <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-light">Профиль</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">Выйти</button>
            </form>
        </div>
    </div>
</div>
<nav class="navbar navbar-expand-lg gamer-navbar container">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('products.index', $user->id) }}">
            <span class="brand-icon">🛒</span>Геймер.ру
        </a>
        <div class="d-flex gap-2">
            <a href="{{ route('products.create') }}" class="btn btn-primary">Добавить товар</a>
            @if($isOwner || $isAdmin)
                <a href="{{ route('products.trashed-by-user', $user->username) }}" class="btn btn-outline-light">Корзина</a>
            @endif
        </div>
    </div>
</nav>

<div class="container my-5">
    <h1 class="page-title mb-4">Геймер.ру: устройства для чемпионов</h1>
    <h4 class="text-muted mb-2">Товары пользователя: <strong>{{ $user->name }}</strong> (ID: {{ $user->id }})</h4>
    
    {{-- Счётчики и кнопка подписки --}}
    <div class="d-flex align-items-center flex-wrap gap-3 mb-4">
        <span class="badge bg-secondary">Партнёры: {{ $partnersCount }}</span>
        <span class="badge bg-secondary">Подписчики: {{ $subscribersCount }}</span>
        
        @auth
            @if(!$isOwner && !$isAdmin)
                @if($isSubscribed)
                    <span class="badge bg-success">Вы подписаны @if($isPartner)(Партнёр)@endif</span>
                    <form action="{{ route('friends.destroy', $user) }}" method="POST" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Отписаться</button>
                    </form>
                @else
                    <form action="{{ route('friends.store', $user) }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-primary">Подписаться</button>
                    </form>
                @endif
            @endif
        @endauth
    </div>
    
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($products->isEmpty())
        <p class="text-muted">Пока нет товаров. Добавьте первый!</p>
    @else
        <div class="row g-4">
            @foreach($products as $product)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card product-card h-100">
                        <div class="card-img-wrapper">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->title }}" title="{{ $product->title }}">
                            @else
                                <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center text-white">
                                    Нет фото
                                </div>
                            @endif
                            <span class="card-type">{{ $product->type }}</span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->title }}</h5>
                            <p class="card-text small flex-grow-1">{{ $product->short_desc }}</p>
                            <p class="text-muted small mb-2">Дата релиза: {{ $product->released_at_formatted }}</p>
                            <div class="d-flex flex-wrap gap-2 mt-auto">
                                <a href="{{ route('products.show', $product) }}" class="btn btn-primary btn-sm flex-grow-1">Подробнее</a>

                                @if($product->trashed())
                                    @can('restore-product')
                                        <form action="{{ route('products.restore', $product) }}" method="POST" class="flex-grow-1 d-flex">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm w-100">Восстановить</button>
                                        </form>
                                    @endcan
                                    @can('force-delete-product')
                                        <form action="{{ route('products.force-delete', $product) }}" method="POST" onsubmit="return confirm('Удалить навсегда?')" class="flex-grow-1 d-flex">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-dark btn-sm w-100">Удалить навсегда</button>
                                        </form>
                                    @endcan
                                @else
                                    {{-- Если товар активен --}}
                                    @can('update-product', $product)
                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-secondary btn-sm flex-grow-1">Изменить</a>
                                    @endcan
                                    
                                    @can('delete-product', $product)
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Удалить товар?')" class="flex-grow-1 d-flex">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm w-100">Удалить</button>
                                        </form>
                                    @endcan
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<footer class="container gamer-footer py-4 text-center mt-5">
    <span>Сделала: Мельник Анастасия Владимировна</span>
</footer>

</body>
</html>