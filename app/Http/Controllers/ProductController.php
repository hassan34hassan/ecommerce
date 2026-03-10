<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;

class ProductController extends Controller {
    public function index(Request $request) {
        $products = Product::when($request->search, fn($q) => $q->where('name','like','%'.$request->search.'%'))->latest()->paginate(12);
        $authUser = User::find(session('user_id'));
        return view('products.index', compact('products','authUser'));
    }

    public function show(Product $product) {
        $reviews    = $product->reviews()->with('user')->latest()->get();
        $authUser   = User::find(session('user_id'));
        $userReview = $authUser ? $product->reviews()->where('user_id',$authUser->id)->first() : null;
        return view('products.show', compact('product','reviews','authUser','userReview'));
    }

    public function adminIndex() {
        $products = Product::latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }
    public function create() { return view('admin.products.create'); }
    public function store(Request $request) {
        Product::create(['name' => $request->name, 'price' => $request->price]);
        return redirect()->route('admin.products.index');
    }
    public function edit(Product $product) { return view('admin.products.edit', compact('product')); }
    public function update(Request $request, Product $product) {
        $product->update(['name' => $request->name, 'price' => $request->price]);
        return redirect()->route('admin.products.index');
    }
    public function destroy(Product $product) {
        $product->delete();
        return redirect()->route('admin.products.index');
    }
}
