@extends('layouts.app')
@section('title','Products — VAULT Admin')
@section('page-title','Products')

@section('content')
<div style="display:flex;justify-content:flex-end;margin-bottom:1rem;">
    <a href="{{ route('admin.products.create') }}" class="btn-main">+ New Product</a>
</div>
<div class="tbl-wrap">
    <table class="tbl">
        <thead><tr><th>#</th><th>Name</th><th>Price</th><th>Reviews</th><th></th></tr></thead>
        <tbody>
        @foreach($products as $product)
        <tr>
            <td class="text-muted">{{ $product->id }}</td>
            <td><strong>{{ $product->name }}</strong></td>
            <td class="text-rust" style="font-weight:700;">${{ number_format($product->price,2) }}</td>
            <td class="text-muted">{{ $product->reviews()->count() }}</td>
            <td>
                <div class="gap-sm">
                    <a href="{{ route('admin.products.edit',$product) }}" class="btn-outline btn-sm">Edit</a>
                    <form action="{{ route('admin.products.destroy',$product) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn-danger btn-sm" type="submit" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="pager">
    <a class="{{ $products->onFirstPage()?'disabled':'' }}" href="{{ $products->previousPageUrl() }}">←</a>
    @for($p=1;$p<=$products->lastPage();$p++)
        <{{ $products->currentPage()==$p?'span class="active"':'a href="'.$products->url($p).'"' }}>{{ $p }}</{{ $products->currentPage()==$p?'span':'a' }}>
    @endfor
    <a class="{{ !$products->hasMorePages()?'disabled':'' }}" href="{{ $products->nextPageUrl() }}">→</a>
</div>
@endsection
