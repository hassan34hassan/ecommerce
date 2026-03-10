@extends('layouts.app')
@section('title','Payments — VAULT Admin')
@section('page-title','Payments')

@section('content')
<!-- Revenue banner -->
<div class="stat-card" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;padding:1.6rem;">
    <div>
        <div class="stat-lbl">Total Revenue</div>
        <div class="stat-num" style="font-size:2.5rem;">${{ number_format($totalRevenue,2) }}</div>
    </div>
    <i class="bi bi-currency-dollar" style="font-size:3.5rem;opacity:.12;"></i>
</div>

<div class="tbl-wrap">
    <table class="tbl">
        <thead><tr><th>ID</th><th>Order #</th><th>Customer</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
        @forelse($payments as $p)
        <tr>
            <td class="text-muted">{{ $p->id }}</td>
            <td class="text-rust"><strong>#{{ $p->order_id }}</strong></td>
            <td><strong>{{ $p->order->user->name }}</strong><br><span class="text-muted" style="font-size:.76rem;">{{ $p->order->user->email }}</span></td>
            <td style="color:#2d6a4f;font-weight:700;">${{ number_format($p->amount,2) }}</td>
            <td style="text-transform:capitalize;" class="text-muted">{{ $p->payment_method }}</td>
            <td><span class="badge badge-green">{{ ucfirst($p->status) }}</span></td>
            <td class="text-muted">{{ $p->created_at->format('M d, Y H:i') }}</td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;padding:2.5rem;color:#9a8a7a;">No payments yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="pager">
    <a class="{{ $payments->onFirstPage()?'disabled':'' }}" href="{{ $payments->previousPageUrl() }}">←</a>
    @for($p=1;$p<=$payments->lastPage();$p++)
        <{{ $payments->currentPage()==$p?'span class="active"':'a href="'.$payments->url($p).'"' }}>{{ $p }}</{{ $payments->currentPage()==$p?'span':'a' }}>
    @endfor
    <a class="{{ !$payments->hasMorePages()?'disabled':'' }}" href="{{ $payments->nextPageUrl() }}">→</a>
</div>
@endsection
