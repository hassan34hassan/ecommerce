@extends('layouts.app')
@section('title','Order #'.$order->id.' — VAULT')
@section('page-title','Order #'.$order->id)

@section('content')
<a href="{{ route('orders.index') }}" class="btn-outline btn-sm" style="display:inline-block;margin-bottom:1.5rem;">← Back</a>

<div style="display:grid;grid-template-columns:1fr 300px;gap:1.5rem;align-items:start;">
    <div class="card">
        <div class="eyebrow">Order Details</div>
        <h5 class="serif" style="font-weight:700;margin-bottom:1rem;">Items</h5>
        <p class="text-muted" style="font-size:.86rem;">Order placed on {{ $order->created_at->format('M d, Y') }}</p>
        <div style="padding:1rem 0;border-top:1px solid #ddd6cc;">
            <div style="display:flex;justify-content:space-between;font-size:.9rem;">
                <span>Order Total</span>
                <strong class="serif text-rust" style="font-size:1.1rem;">${{ number_format($order->total,2) }}</strong>
            </div>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:1rem;">
        <div class="card">
            <div class="eyebrow">Payment</div>
            @if($order->payment)
            <table style="width:100%;font-size:.84rem;margin-top:.5rem;">
                <tr><td class="text-muted" style="padding:.3rem 0;">Amount</td><td style="text-align:right;color:#2d6a4f;font-weight:700;">${{ number_format($order->payment->amount,2) }}</td></tr>
                <tr><td class="text-muted" style="padding:.3rem 0;">Method</td><td style="text-align:right;text-transform:capitalize;">{{ $order->payment->payment_method }}</td></tr>
                <tr><td class="text-muted" style="padding:.3rem 0;">Status</td><td style="text-align:right;"><span class="badge badge-green">{{ ucfirst($order->payment->status) }}</span></td></tr>
            </table>
            @else
            <p class="text-muted" style="font-size:.86rem;margin:.5rem 0;">No payment recorded.</p>
            @endif
        </div>

        <div class="card">
            <div class="eyebrow">Customer</div>
            <p style="font-size:.88rem;margin:.5rem 0;font-weight:600;">{{ $order->user->name }}</p>
            <p class="text-muted" style="font-size:.82rem;margin:0;">{{ $order->user->email }}</p>
        </div>
    </div>
</div>
@endsection
