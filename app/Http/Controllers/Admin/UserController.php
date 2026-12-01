<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('is_admin', false)->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $orders = Order::where('user_id', $user->id)->with('book')->latest()->get();
        return view('admin.users.show', compact('user', 'orders'));
    }
}
