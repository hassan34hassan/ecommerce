@extends('layouts.app')
@section('title','Shop — VAULT')
@section('page-title','The Shop')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
    <div>
        <div class="eyebrow">Browse</div>
        <h2 class="serif" style="font-size:1.4rem;font-weight:700;margin:0;">All Products</h2>
    </div>
    <form style="display:flex;gap:.5rem;" action="{{ route('products.index') }}" method="GET">
        <input class="inp inp-sm" type="text" name="search" value="{{ request('search') }}" placeholder="Search…" style="width:180px;">
        <button class="btn-main btn-sm" type="submit">Go</button>
        @if(request('search'))<a href="{{ route('products.index') }}" class="btn-outline btn-sm">Clear</a>@endif
    </form>
</div>

@if($products->count())
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:1rem;">
        @foreach($products as $product)
        <div class="card-flush">
            <div class="product-img-ph"><i class="bi bi-box-seam"></i></div>
            <div class="card-body">
                <div class="product-title">{{ $product->name }}</div>
                <div class="product-price">${{ number_format($product->price,2) }}</div>
                <div class="product-stars mb-1">
                    @for($i=1;$i<=5;$i++){{ $i<=$product->avgRating()?'★':'☆' }}@endfor
                    <span class="text-muted" style="font-size:.72rem;">({{ $product->reviews()->count() }})</span>
                </div>
                <div class="product-actions">
                    <a href="{{ route('products.show',$product) }}" class="btn-outline btn-sm">View</a>
                    @if($authUser && !$authUser->isAdmin())
                    <form action="{{ route('cart.add',$product) }}" method="POST">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button class="btn-main btn-sm" type="submit">+ Cart</button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="pager">
        <a class="{{ $products->onFirstPage() ? 'disabled' : '' }}" href="{{ $products->previousPageUrl() }}">←</a>
        @for($p=1;$p<=$products->lastPage();$p++)
            <{{ $products->currentPage()==$p ? 'span class="active"' : 'a href="'.$products->url($p).'"' }}>{{ $p }}</{{ $products->currentPage()==$p ? 'span' : 'a' }}>
        @endfor
        <a class="{{ !$products->hasMorePages() ? 'disabled' : '' }}" href="{{ $products->nextPageUrl() }}">→</a>
    </div>
@else
    <div style="text-align:center;padding:4rem 0;color:#9a8a7a;">
        <i class="bi bi-search" style="font-size:3rem;opacity:.4;"></i>
        <p class="mt-2">No products found.</p>
    </div>
@endif
@endsection
