@extends('layouts.app')
@section('title','Orders — VAULT')
@section('page-title','My Orders')

@section('content')
@if($orders->isEmpty())
<div style="text-align:center;padding:4rem 0;">
    <i class="bi bi-receipt" style="font-size:3.5rem;color:#c8bfb2;"></i>
    <h3 class="serif mt-2">No orders yet</h3>
    <a href="{{ route('products.index') }}" class="btn-main mt-2" style="display:inline-block;">Start Shopping</a>
</div>
@else
<div class="tbl-wrap">
    <table class="tbl">
        <thead><tr><th>Order #</th><th>Date</th><th>Total</th><th>Payment</th><th>Method</th><th></th></tr></thead>
        <tbody>
        @foreach($orders as $order)
        <tr>
            <td><strong class="text-rust">#{{ $order->id }}</strong></td>
            <td>{{ $order->created_at->format('M d, Y') }}</td>
            <td><strong>${{ number_format($order->total,2) }}</strong></td>
            <td>
                @if($order->payment)
                    <span class="badge badge-green">{{ ucfirst($order->payment->status) }}</span>
                @else
                    <span class="badge badge-orange">Unpaid</span>
                @endif
            </td>
            <td class="text-muted" style="text-transform:capitalize;">{{ $order->payment?->payment_method ?? '—' }}</td>
            <td><a href="{{ route('orders.show',$order) }}" class="btn-outline btn-sm">View</a></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
