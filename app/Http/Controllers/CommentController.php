<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Product;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    //сохранение нового комментария
    public function store(Request $request, Product $product)
    {
        //запрещаем писать отзывы на удаленный товар
        if ($product->trashed()) {
            return back()->with('error', 'Нельзя оставлять отзывы на удаленный товар');
        }

        //валидация текста
        $request->validate([
            'text' => 'required|string|max:1000',
        ]);

        //создаем комментарий от имени авторизованного пользователя
        $product->comments()->create([
            'user_id' => auth()->id(),
            'text' => $request->text,
        ]);

        return back()->with('success', 'Комментарий успешно добавлен');
    }

    //мягкое удаление комментария
    public function destroy(Comment $comment)
    {
        //проверяем права пользователя
        $user = auth()->user();
        $isAdmin = $user->is_admin;
        $isAuthor = $user->id === $comment->user_id;
        $isProductOwner = $user->id === $comment->product->user_id;

        //удалить может админ автор или владелец товара
        if (!$isAdmin && !$isAuthor && !$isProductOwner) {
            abort(403, 'У вас нет прав на удаление этого комментария');
        }

        $comment->delete();

        return back()->with('success', 'Комментарий удален');
    }

    //восстановление удаленного комментария только для админа
    public function restore(Comment $comment)
    {
        if (!auth()->user()->is_admin) {
            abort(403, 'Только администратор может восстанавливать отзывы');
        }

        $comment->restore();

        return back()->with('success', 'Комментарий восстановлен');
    }
}