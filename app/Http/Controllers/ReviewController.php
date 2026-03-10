<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;

class ReviewController extends Controller {
    public function store(Request $request, Product $product) {
        Review::create(['user_id' => session('user_id'), 'product_id' => $product->id, 'rating' => $request->rating, 'comment' => $request->comment]);
        return back();
    }
    public function destroy(Review $review) {
        $review->delete();
        return back();
    }
}
