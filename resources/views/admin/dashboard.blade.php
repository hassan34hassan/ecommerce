@extends('layouts.app')
@section('title','Dashboard — VAULT Admin')
@section('page-title','Dashboard')

@section('content')
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:2rem;">
    <div class="stat-card"><div class="stat-num">{{ $stats['users'] }}</div><div class="stat-lbl">Users</div></div>
    <div class="stat-card"><div class="stat-num">{{ $stats['products'] }}</div><div class="stat-lbl">Products</div></div>
    <div class="stat-card"><div class="stat-num">{{ $stats['orders'] }}</div><div class="stat-lbl">Orders</div></div>
    <div class="stat-card"><div class="stat-num">${{ number_format($stats['revenue'],0) }}</div><div class="stat-lbl">Revenue</div></div>
</div>

<div class="eyebrow">Latest</div>
<h5 class="serif" style="font-weight:700;margin-bottom:1rem;">Recent Payments</h5>
<div class="tbl-wrap">
    <table class="tbl">
        <thead><tr><th>Order #</th><th>Customer</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
        @forelse($recentPayments as $p)
        <tr>
            <td class="text-rust"><strong>#{{ $p->order_id }}</strong></td>
            <td>{{ $p->order->user->name }}</td>
            <td style="color:#2d6a4f;font-weight:700;">${{ number_format($p->amount,2) }}</td>
            <td style="text-transform:capitalize;" class="text-muted">{{ $p->payment_method }}</td>
            <td><span class="badge badge-green">{{ ucfirst($p->status) }}</span></td>
            <td class="text-muted">{{ $p->created_at->format('M d, Y') }}</td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;padding:2rem;color:#9a8a7a;">No payments yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
