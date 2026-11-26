<x-app-layout>
    <div class="text-center my-5">
        <h1 class="page-title mb-4">Личный кабинет</h1>
        <p class="text-muted mb-4">Добро пожаловать в Геймер.ру!</p>
        <a href="{{ route('products.index', auth()->user()->username) }}" class="btn btn-primary btn-lg">
            Перейти к моим товарам
        </a>
    </div>
</x-app-layout>