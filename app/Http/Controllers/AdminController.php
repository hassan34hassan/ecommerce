<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\{User, Role, Product, Order, Payment, Review};

class AdminController extends Controller {
    public function dashboard() {
        $stats = [
            'users'    => User::count(),
            'products' => Product::count(),
            'orders'   => Order::count(),
            'revenue'  => Payment::where('status','paid')->sum('amount'),
        ];
        $recentPayments = Payment::with('order.user')->latest()->take(8)->get();
        return view('admin.dashboard', compact('stats','recentPayments'));
    }

    public function users() {
        $users = User::with('roles')->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function editUser(User $user) {
        $roles = Role::all();
        $user->load('roles');
        return view('admin.users.edit', compact('user','roles'));
    }

    public function updateUser(Request $request, User $user) {
        $user->roles()->sync($request->input('roles', []));
        $user->update(['is_suspended' => $request->boolean('is_suspended')]);
        return redirect()->route('admin.users');
    }

    public function payments() {
        $payments     = Payment::with('order.user')->latest()->paginate(20);
        $totalRevenue = Payment::where('status','paid')->sum('amount');
        return view('admin.payments.index', compact('payments','totalRevenue'));
    }

    public function reviews() {
        $reviews = Review::with('user','product')->latest()->paginate(20);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function destroyReview(Review $review) {
        $review->delete();
        return back();
    }
}
