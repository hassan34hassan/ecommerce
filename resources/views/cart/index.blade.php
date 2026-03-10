@extends('layouts.app')
@section('title','Cart — VAULT')
@section('page-title','Your Cart')

@section('content')
@if(empty($cart))
<div style="text-align:center;padding:4rem 0;">
    <i class="bi bi-bag" style="font-size:4rem;color:#c8bfb2;"></i>
    <h3 class="serif mt-2">Your cart is empty</h3>
    <a href="{{ route('products.index') }}" class="btn-main mt-2" style="display:inline-block;">Browse Shop</a>
</div>
@else
<div style="display:grid;grid-template-columns:1fr 320px;gap:1.5rem;align-items:start;">
    <!-- Items -->
    <div class="tbl-wrap">
        <table class="tbl">
            <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
            <tbody>
            @foreach($cart as $id => $item)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:.7rem;">
                        <div class="cart-img-ph"><i class="bi bi-box-seam"></i></div>
                        <span style="font-weight:600;font-size:.9rem;">{{ $item['name'] }}</span>
                    </div>
                </td>
                <td>${{ number_format($item['price'],2) }}</td>
                <td>
                    <form class="qty-form" action="{{ route('cart.update',$id) }}" method="POST">
                        @csrf @method('PATCH')
                        <input class="inp inp-sm" type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" style="width:55px;">
                        <button class="btn-outline btn-sm" type="submit">↺</button>
                    </form>
                </td>
                <td><strong>${{ number_format($item['price']*$item['quantity'],2) }}</strong></td>
                <td>
                    <form action="{{ route('cart.remove',$id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn-danger" type="submit">✕</button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
        <div style="padding:.8rem 1rem;border-top:1px solid #ddd6cc;">
            <form action="{{ route('cart.clear') }}" method="POST">
                @csrf @method('DELETE')
                <button class="btn-outline btn-sm" type="submit">Clear Cart</button>
            </form>
        </div>
    </div>

    <!-- Summary -->
    <div class="order-summary">
        <h5 class="serif" style="font-weight:700;margin-bottom:1rem;">Order Summary</h5>
        @foreach($cart as $item)
        <div class="summary-row">
            <span>{{ $item['name'] }} ×{{ $item['quantity'] }}</span>
            <span>${{ number_format($item['price']*$item['quantity'],2) }}</span>
        </div>
        @endforeach
        <div class="summary-total">
            <strong>Total</strong>
            <strong class="serif text-rust" style="font-size:1.2rem;">${{ number_format($total,2) }}</strong>
        </div>
        <a href="{{ route('payment.show') }}" class="btn-main btn-full mt-2" style="display:block;text-align:center;margin-top:1rem;">Checkout</a>
    </div>
</div>
@endif
@endsection
