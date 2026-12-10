<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Корзина - Геймер.ру</title>
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>

<div class="bg-dark text-white py-2 mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ route('products.index', Auth::user()->username) }}" class="text-white text-decoration-none fs-5">🛒 Геймер.ру</a>
        <div class="d-flex align-items-center gap-2">
            <span>Вы: <strong>{{ Auth::user()->name }}</strong> <span class="badge bg-danger">Админ</span></span>
            <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-light">Все продавцы</a>
            <a href="{{ route('products.index', Auth::user()->username) }}" class="btn btn-sm btn-outline-light">Мои товары</a>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">Выйти</button>
            </form>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h1 class="page-title mb-0">Удаленные товары всех продавцов</h1>
        <div class="d-flex gap-2">
            <form method="POST" action="{{ route('products.restore-all') }}" onsubmit="return confirm('Восстановить все удалённые товары?')">
                @csrf
                <button type="submit" class="btn btn-success">Восстановить все</button>
            </form>
            <form method="POST" action="{{ route('products.force-delete-all') }}" onsubmit="return confirm('Удалить всё навсегда?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-dark">Удалить все навсегда</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($products->isEmpty())
        <p class="text-muted">Корзина пуста.</p>
    @else
        <div class="row g-4">
            @foreach($products as $product)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card product-card h-100 border-danger">
                        <div class="card-img-wrapper position-relative">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->title }}">
                            @else
                                <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center text-white" style="height: 200px;">Нет фото</div>
                            @endif
                            <span class="card-type">{{ $product->type }}</span>
                            <span class="badge bg-danger position-absolute top-0 end-0 m-2">Удалён</span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->title }}</h5>
                            <p class="card-text small flex-grow-1">{{ $product->short_desc }}</p>
                            <p class="text-muted small mb-2">
                                Продавец: {{ $product->user->name ?? 'нет владельца' }}
                                <br>Удалён: {{ $product->deleted_at?->format('d.m.Y H:i') }}
                            </p>
                            <div class="d-flex flex-wrap gap-2 mt-auto">
                                <a href="{{ route('products.show', $product) }}" class="btn btn-primary btn-sm flex-grow-1">Подробнее</a>
                                <form action="{{ route('products.restore', $product) }}" method="POST" class="flex-grow-1 d-flex">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm w-100">Восстановить</button>
                                </form>
                                <form action="{{ route('products.force-delete', $product) }}" method="POST" onsubmit="return confirm('Удалить навсегда?')" class="flex-grow-1 d-flex">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-dark btn-sm w-100">Удалить навсегда</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

</body>
</html>