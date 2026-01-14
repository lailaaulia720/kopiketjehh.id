<?php

namespace App\Http\Controllers;

use App\Models\Order;

class AdminController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->get();

        return view('admin.dashboard', compact('orders'));
    }
}
