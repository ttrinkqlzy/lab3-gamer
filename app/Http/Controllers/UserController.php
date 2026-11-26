<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    //список всех продавцов
    public function index()
    {
        //берем всех пользователей
        $users = User::orderBy('id', 'asc')->get();
        
        return view('users.index', compact('users'));
    }
}