<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Лента - Геймер.ру</title>
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>

<div class="bg-dark text-white py-2 mb-4">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="{{ route('products.index', auth()->user()->username) }}" class="text-white text-decoration-none fs-5">🛒 Геймер.ру</a>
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
            <a href="{{ route('friends.index') }}" class="btn btn-sm btn-outline-light">Партнёры</a>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">Выйти</button>
            </form>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <h1 class="page-title mb-4">Лента новинок</h1>
            
            @if($products->isEmpty())
                <p class="text-muted">В ленте пока пусто. Подпишитесь на других продавцов, чтобы видеть их новинки!</p>
            @else
                @foreach($products as $product)
                    <div class="card mb-4 shadow-sm">
                        {{-- Шапка поста --}}
                        <div class="card-header bg-white d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                {{ mb_substr($product->user->name, 0, 1) }}
                            </div>
                            <div>
                                <strong>{{ $product->user->name }}</strong>
                                <small class="text-muted d-block">{{ $product->created_at->diffForHumans() }}</small>
                            </div>
                            <span class="badge bg-dark ms-auto">{{ $product->type }}</span>
                        </div>
                        
                        {{-- картинка поста --}}
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->title }}" style="max-height: 500px; object-fit: cover;">
                        @endif
                        
                        {{-- тело поста --}}
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->title }}</h5>
                            <p class="card-text">{{ $product->short_desc }}</p>
                            
                            {{-- Блок с комментариями --}}
                            @if($product->comments->isNotEmpty())
                                @php
                                    $comment = $product->comments->first();
                                    $isFriend = in_array($comment->user_id, $friendIds);
                                @endphp
                                <div class="p-3 rounded mb-3 mt-3 {{ $isFriend ? 'bg-success bg-opacity-10 border border-success border-2' : 'bg-light' }}">
                                    <div class="mb-1">
                                        <strong>{{ $comment->user->name ?? 'Пользователь' }}</strong>
                                        @if($isFriend)
                                            <span class="badge bg-success ms-1">🤝 Друг</span>
                                        @endif
                                        <small class="text-muted ms-2">{{ $comment->created_at->diffForHumans() }}</small>
                                        <p class="mb-1 mt-1">{{ $comment->text }}</p>
                                    </div>
                                    
                                    {{-- Если комментов больше одного показываем ссылку на все --}}
                                    @if($product->comments_count > 1)
                                        <a href="{{ route('products.show', $product) }}" class="small text-decoration-none">
                                            Посмотреть все комментарии ({{ $product->comments_count }})
                                        </a>
                                    @endif
                                </div>
                            @else
                                <div class="bg-light p-3 rounded mb-3 mt-3">
                                    <p class="text-muted small mb-0">Комментариев пока нет.</p>
                                </div>
                            @endif
                            
                            {{-- кнопки --}}
                            <div class="d-flex gap-2 flex-wrap mt-3">
                                <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-primary">
                                    Подробнее
                                </a>
                                <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-secondary">
                                    💬 Написать комментарий
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
                
                <div class="mt-4">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
</body>
</html>