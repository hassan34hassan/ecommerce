@extends('layouts.app')
@section('title',$product->name.' — VAULT')
@section('page-title',$product->name)

@section('content')
<div style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;margin-bottom:2rem;">
    <div class="product-img-ph" style="height:300px;font-size:5rem;"><i class="bi bi-box-seam"></i></div>
    <div>
        <div class="eyebrow">Product</div>
        <h2 class="serif" style="font-size:1.8rem;font-weight:700;margin-bottom:.5rem;">{{ $product->name }}</h2>
        <div class="product-stars mb-1">
            @for($i=1;$i<=5;$i++){{ $i<=$product->avgRating()?'★':'☆' }}@endfor
            <span class="text-muted"> {{ $product->avgRating() }}/5 · {{ $reviews->count() }} reviews</span>
        </div>
        <div class="product-price" style="font-size:2rem;margin-bottom:1rem;">${{ number_format($product->price,2) }}</div>

        @if($authUser && !$authUser->isAdmin())
        <form style="display:flex;gap:.5rem;align-items:center;" action="{{ route('cart.add',$product) }}" method="POST">
            @csrf
            <input class="inp" type="number" name="quantity" value="1" min="1" style="width:70px;">
            <button class="btn-main" type="submit">Add to Cart</button>
        </form>
        @elseif(!$authUser)
            <a href="{{ route('login') }}" class="btn-main">Sign In to Buy</a>
        @endif
    </div>
</div>

<hr style="border-color:#ddd6cc;margin:1.5rem 0;">
<div class="eyebrow">Reviews</div>
<h3 class="serif" style="font-size:1.2rem;font-weight:700;margin-bottom:1rem;">Customer Reviews</h3>

@forelse($reviews as $r)
<div class="card mb-1" style="margin-bottom:.6rem;">
    <div style="display:flex;justify-content:space-between;margin-bottom:.3rem;">
        <strong style="font-size:.88rem;">{{ $r->user->name }}</strong>
        <span class="text-muted" style="font-size:.76rem;">{{ $r->created_at->format('M d, Y') }}</span>
    </div>
    <div class="product-stars mb-1">@for($i=1;$i<=5;$i++){{ $i<=$r->rating?'★':'☆' }}@endfor</div>
    @if($r->comment)<p style="font-size:.86rem;color:#6b5e4e;margin:0;">{{ $r->comment }}</p>@endif
</div>
@empty
<p class="text-muted" style="font-size:.88rem;">No reviews yet.</p>
@endforelse

@if($authUser && !$authUser->isAdmin() && !$userReview)
<div class="card mt-2">
    <h5 class="serif" style="font-weight:700;margin-bottom:1rem;">Write a Review</h5>
    <form action="{{ route('reviews.store',$product) }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="lbl">Rating</label>
            <select class="inp" name="rating" style="width:140px;">
                @for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }} star{{ $i>1?'s':'' }}</option>@endfor
            </select>
        </div>
        <div class="form-group">
            <label class="lbl">Comment</label>
            <textarea class="inp" name="comment" rows="3"></textarea>
        </div>
        <button class="btn-main" type="submit">Submit</button>
    </form>
</div>
@endif
@endsection
