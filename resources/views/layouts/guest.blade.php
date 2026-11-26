<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Геймер.ру') }}</title>
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow" style="width: 100%; max-width: 450px;">
            <div class="card-header text-center bg-dark text-white">
                <h3 class="mb-0">🛒 Геймер.ру</h3>
            </div>
            <div class="card-body">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>