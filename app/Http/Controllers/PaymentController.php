<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;

class PaymentController extends Controller {
    public function show() {
        $cart     = session('cart', []);
        $total    = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
        $authUser = User::with('address')->find(session('user_id'));
        return view('payment.form', compact('cart','total','authUser'));
    }

    public function process(Request $request) {
        $cart  = session('cart', []);
        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);

        // Create order
        $order = Order::create(['user_id' => session('user_id'), 'total' => $total]);

        // Create payment
        Payment::create([
            'order_id'       => $order->id,
            'amount'         => $total,
            'payment_method' => $request->payment_method,
            'status'         => 'paid',
        ]);

        session()->forget('cart');
        return redirect()->route('orders.index')->with('success', 'Payment successful!');
    }
}
