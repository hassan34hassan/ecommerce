@extends('layouts.app')
@section('title','Edit Product — VAULT Admin')
@section('page-title','Edit Product')

@section('content')
<a href="{{ route('admin.products.index') }}" class="btn-outline btn-sm" style="display:inline-block;margin-bottom:1.5rem;">← Back</a>
<div style="max-width:420px;">
<div class="card">
    <form action="{{ route('admin.products.update',$product) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label class="lbl">Name</label>
            <input class="inp" type="text" name="name" value="{{ $product->name }}" required>
        </div>
        <div class="form-group">
            <label class="lbl">Price ($)</label>
            <input class="inp" type="number" name="price" value="{{ $product->price }}" step="0.01" min="0" required>
        </div>
        <div class="gap-sm mt-2">
            <button class="btn-main" type="submit">Update</button>
            <a href="{{ route('admin.products.index') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
</div>
</div>
@endsection
