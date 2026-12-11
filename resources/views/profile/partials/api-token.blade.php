<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            API доступ
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            сгенерируйте персональный oauth2 токен для работы с rest api
        </p>
    </header>

    @if (session('api_token'))
        <div class="mt-4 alert alert-success">
            <p class="fw-bold">ваш новый api токен скопируйте его сейчас больше он не отобразится</p>
            <textarea class="form-control" rows="3" readonly onclick="this.select()">{{ session('api_token') }}</textarea>
            <small class="text-muted">используйте заголовок Authorization Bearer в запросах к api</small>
        </div>
    @endif

    <form method="post" action="{{ route('profile.api-token') }}" class="mt-4">
        @csrf

        <button type="submit" class="btn btn-primary">
            сгенерировать новый api токен
        </button>
    </form>
</section>