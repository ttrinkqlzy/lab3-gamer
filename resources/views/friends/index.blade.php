<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои партнёры - Геймер.ру</title>
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>

<div class="bg-dark text-white py-2 mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            Вы вошли как: <strong>{{ Auth::user()->name }}</strong> 
            @if(Auth::user()->is_admin) <span class="badge bg-danger">Админ</span> @endif
        </div>
        <a href="{{ route('products.index', Auth::user()->username) }}" class="btn btn-sm btn-outline-light">← Мои товары</a>
    </div>
</div>

<div class="container my-5">
    <h1 class="page-title mb-4">Мои партнёры</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- блок новых подписчиков --}}
    @if($notifications->isNotEmpty())
        <div class="card mb-4 border-primary">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <span>🔔 Новые подписчики ({{ $notifications->count() }})</span>
                <form action="{{ route('friends.notifications.read') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-light">Отметить прочитанными</button>
                </form>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    @foreach($notifications as $notification)
                        <li class="mb-2">
                            <strong>{{ $notification->data['subscriber_name'] }}</strong> подписался на вас
                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="row">
        {{-- кого я читаю --}}
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-dark text-white">
                    Я подписан на ({{ $following->count() }})
                </div>
                <div class="card-body">
                    @forelse($following as $user)
                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                            <div>
                                <strong>{{ $user->name }}</strong>
                                <small class="text-muted d-block">@ {{ $user->username }}</small>
                                @if($user->pivot->status === 'partner')
                                    <span class="badge bg-success">Партнёр</span>
                                @else
                                    <span class="badge bg-secondary">Подписчик</span>
                                @endif
                            </div>
                            <form action="{{ route('friends.destroy', $user) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Отписаться</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted">Вы пока ни на кого не подписаны.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- кто читает меня --}}
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-dark text-white">
                    Подписаны на меня ({{ $subscribers->count() }})
                </div>
                <div class="card-body">
                    @forelse($subscribers as $user)
                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                            <div>
                                <strong>{{ $user->name }}</strong>
                                <small class="text-muted d-block">@ {{ $user->username }}</small>
                                @if($user->pivot->status === 'partner')
                                    <span class="badge bg-success">Партнёр</span>
                                @else
                                    <span class="badge bg-secondary">Подписчик</span>
                                @endif
                            </div>
                            @if($following->contains($user))
                                <form action="{{ route('friends.destroy', $user) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Отписаться</button>
                                </form>
                            @else
                                <form action="{{ route('friends.store', $user) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary">Подписаться в ответ</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted">На вас пока никто не подписан.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>