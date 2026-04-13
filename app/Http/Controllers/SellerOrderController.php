<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class SellerOrderController extends Controller
{
    public function index()
    {
        $orders = Order::whereHas('items.product', function ($q) {
            $q->where('user_id', auth()->id());
        })
        ->with('items.product')
        ->latest()
        ->get();

        return view('seller.orders.index', compact('orders'));
    }
}