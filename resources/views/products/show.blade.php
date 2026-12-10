<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->title }} - Геймер.ру</title>
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>

<nav class="navbar navbar-expand-lg gamer-navbar container">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('products.index', auth()->user()->username) }}">
            <span class="brand-icon">🛒</span>Геймер.ру
        </a>

        <a href="{{ route('products.index', $product->user->username) }}" class="btn btn-load">← На главную</a>
    </div>
</nav>

<div class="container my-5">
    <div class="row">
        <div class="col-md-6">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->title }}" title="{{ $product->title }}">
            @else
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" style="height: 300px;">
                    Нет фото
                </div>
            @endif
        </div>
        <div class="col-md-6">
            <span class="badge bg-dark mb-2">{{ $product->type }}</span>
            @if($product->trashed())
                <span class="badge bg-danger mb-2 ms-1">Удалён</span>
            @endif

            <h1 class="page-title">{{ $product->title }}</h1>
            <p class="text-muted">Дата релиза: {{ $product->released_at_formatted }}</p>
            <p>{{ $product->short_desc }}</p>
            <hr>
            <p>{{ $product->full_desc }}</p>
            <p><strong>Подсказка:</strong> {{ $product->hint_word }} — {{ $product->hint_text }}</p>

            <div class="d-flex flex-wrap gap-2 mt-4">
                @if($product->trashed())
                  
                    @can('restore-product')
                        <form action="{{ route('products.restore', $product) }}" method="POST" class="d-flex">
                            @csrf
                            <button type="submit" class="btn btn-success">Восстановить</button>
                        </form>
                    @endcan
                    @can('force-delete-product')
                        <form action="{{ route('products.force-delete', $product) }}" method="POST" onsubmit="return confirm('Удалить навсегда?')" class="d-flex">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-dark">Удалить навсегда</button>
                        </form>
                    @endcan
                    <a href="{{ route('products.index', $product->user->username) }}" class="btn btn-secondary">Назад</a>
                @else
                    @can('update-product', $product)
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">Изменить</a>
                    @endcan
                    @can('delete-product', $product)
                        <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Удалить товар?')" class="d-flex">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Удалить</button>
                        </form>
                    @endcan
                    <a href="{{ route('products.index', $product->user->username) }}" class="btn btn-secondary">Назад</a>
                @endif
            </div>
        </div>
    </div>
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="page-title mb-4">Отзывы</h3>

                {{-- Вывод сообщений --}}
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                {{-- Форма добавления отзыва (только если товар не удален) --}}
                @if(!$product->trashed())
                    @auth
                    <div class="card mb-4">
                        <div class="card-body">
                            <form action="{{ route('comments.store', $product) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="text" class="form-label">Оставить отзыв</label>
                                    <textarea name="text" id="text" rows="3" class="form-control" required placeholder="Напишите ваш отзыв..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Отправить</button>
                            </form>
                        </div>
                    </div>
                    @endauth
                @else
                    <div class="alert alert-warning">Товар удален. Оставлять новые отзывы нельзя.</div>
                @endif

                {{-- Список отзывов включая удаленные --}}
                @php
                    $comments = $product->comments()->withTrashed()->latest()->get();
                @endphp

                @forelse($comments as $comment)
                    @php
                        $isTrashed = $comment->trashed();
                        $isAdmin = auth()->check() && auth()->user()->is_admin;
                        $isOwner = auth()->check() && auth()->id() === $product->user_id;
                        //показываем удаленный отзыв только админу или владельцу товара
                        $showComment = !$isTrashed || $isAdmin || $isOwner;
                        //проверяем является ли автор комментария другом
                        $isFriend = in_array($comment->user_id, $friendIds);
                    @endphp

                    @if($showComment)
                    {{-- Если друг то добавляем зеленую рамку --}}
                    <div class="card mb-3 {{ $isTrashed ? 'border-danger opacity-75' : ($isFriend ? 'border-success border-2' : '') }}">
                        {{-- Если друг красим фон в легкий зеленый --}}
                        <div class="card-body {{ $isFriend && !$isTrashed ? 'bg-success bg-opacity-10' : '' }}">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <strong>{{ $comment->user->name ?? 'Удаленный пользователь' }}</strong>
                                    {{-- Добавляем бейдж друга --}}
                                    @if($isFriend && !$isTrashed)
                                        <span class="badge bg-success ms-1">🤝 Друг</span>
                                    @endif
                                    
                                    <small class="text-muted ms-2">{{ $comment->created_at->format('d.m.Y H:i') }}</small>
                                    @if($isTrashed)
                                        <span class="badge bg-danger ms-2">Удален</span>
                                    @endif
                                </div>
                                @if(auth()->check())
                                    <div class="d-flex gap-2">
                                        {{-- Кнопка удаления --}}
                                        @if(($isAdmin || auth()->id() === $comment->user_id || $isOwner) && !$isTrashed)
                                            <form action="{{ route('comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Удалить отзыв?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                                            </form>
                                        @endif
                                        
                                        {{-- Кнопка восстановления для админа --}}
                                        @if($isTrashed && $isAdmin)
                                            <form action="{{ route('comments.restore', $comment) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">Восстановить</button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            <p class="mt-2 mb-0">{{ $comment->text }}</p>
                        </div>
                    </div>
                    @endif
                @empty
                    <p class="text-muted">Отзывов пока нет.</p>
                @endforelse
            </div>
        </div>
</div>

</body>
</html>