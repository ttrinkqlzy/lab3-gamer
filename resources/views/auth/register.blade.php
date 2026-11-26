<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label fw-bold">Имя</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="form-control">
            @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="username" class="form-label fw-bold">Никнейм (для ссылки)</label>
            <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username" class="form-control" placeholder="например, razer">
            @error('username') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-3">
            <label for="email" class="form-label fw-bold">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="form-control">
            @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-bold">Пароль</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" class="form-control">
            @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label fw-bold">Повторите пароль</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="form-control">
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <a class="text-muted small text-decoration-none" href="{{ route('login') }}">
                Уже есть аккаунт?
            </a>
            <button type="submit" class="btn btn-primary px-4">
                Зарегистрироваться
            </button>
        </div>
    </form>
</x-guest-layout>