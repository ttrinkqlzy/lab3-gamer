<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-3 text-success" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-bold">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="form-control">
            @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-bold">Пароль</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="form-control">
            @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="remember" id="remember_me" class="form-check-input">
            <label for="remember_me" class="form-check-label">Запомнить меня</label>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
            @if (Route::has('password.request'))
                <a class="text-muted small text-decoration-none" href="{{ route('password.request') }}">
                    Забыли пароль?
                </a>
            @endif

            <button type="submit" class="btn btn-primary px-4">
                Войти
            </button>
        </div>
        
        <div class="text-center mt-3">
            <span class="text-muted small">Нет аккаунта?</span> 
            <a href="{{ route('register') }}" class="text-decoration-none">Зарегистрироваться</a>
        </div>
    </form>
</x-guest-layout>