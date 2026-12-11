<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

//контроллер выдачи персонального токена passport для работы с rest api
class ApiTokenController extends Controller
{
    //создать новый токен для текущего пользователя
    public function store(Request $request)
    {
        $user = $request->user();

        //удаляем все старые токены чтобы не копились
        $user->tokens()->delete();

        //создаём новый персональный токен
        $newToken = $user->createToken('web-profile');

        //токен показываем один раз через flash сессию
        return redirect()
            ->route('profile.edit')
            ->with('api_token', $newToken->accessToken);
    }
}