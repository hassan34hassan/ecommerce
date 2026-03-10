<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\User;

class OrderController extends Controller {
    public function index() {
        $orders   = Order::where('user_id', session('user_id'))->with('payment')->latest()->get();
        $authUser = User::find(session('user_id'));
        return view('orders.index', compact('orders','authUser'));
    }

    public function show(Order $order) {
        $order->load('payment','user');
        $authUser = User::find(session('user_id'));
        return view('orders.show', compact('order','authUser'));
    }
}
