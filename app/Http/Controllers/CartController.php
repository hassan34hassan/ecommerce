<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;

class CartController extends Controller {
    public function index() {
        $cart     = session('cart', []);
        $total    = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
        $authUser = User::with('address')->find(session('user_id'));
        return view('cart.index', compact('cart','total','authUser'));
    }

    public function add(Request $request, Product $product) {
        $cart = session('cart', []);
        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += (int)$request->quantity;
        } else {
            $cart[$product->id] = ['product_id' => $product->id, 'name' => $product->name, 'price' => $product->price, 'quantity' => (int)$request->quantity];
        }
        session(['cart' => $cart]);
        return back();
    }

    public function update(Request $request, int $productId) {
        $cart = session('cart', []);
        $cart[$productId]['quantity'] = (int)$request->quantity;
        session(['cart' => $cart]);
        return back();
    }

    public function remove(int $productId) {
        $cart = session('cart', []);
        unset($cart[$productId]);
        session(['cart' => $cart]);
        return back();
    }

    public function clear() {
        session()->forget('cart');
        return back();
    }
}
