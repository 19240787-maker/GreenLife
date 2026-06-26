<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderTrackingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orders = Order::where('customer_email', $user->email)
                       ->with('items.product')
                       ->latest()
                       ->paginate(10);

        return view('frontend.orders.index', compact('orders'));
    }

    public function show(string $orderNumber)
    {
        $user  = Auth::user();
        $order = Order::where('order_number', $orderNumber)
                      ->where('customer_email', $user->email)
                      ->with('items.product')
                      ->firstOrFail();

        return view('frontend.orders.show', compact('order'));
    }
}
