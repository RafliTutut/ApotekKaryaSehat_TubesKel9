<?php

namespace App\Http\Controllers;

use App\Models\Order;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        $order = Order::where('user_id', $user->id)->latest()->first();

        return view('profile.show', compact('user', 'order'));
    }
}