<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController, ProductController, CartController, PaymentController, OrderController, ReviewController, AddressController, AdminController};

// Public
Route::get('/',          fn() => redirect()->route('products.index'));
Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',    [AuthController::class, 'login'])->name('login.post');
Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/products',  [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Auth required
Route::middleware('auth.custom')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Cart
    Route::get('/cart',                    [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{product}',         [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{productId}',      [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{productId}',     [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart',                 [CartController::class, 'clear'])->name('cart.clear');

    // Payment
    Route::get('/checkout',  [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/checkout', [PaymentController::class, 'process'])->name('payment.process');

    // Orders
    Route::get('/orders',       [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Reviews
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    // Address
    Route::get('/address',  [AddressController::class, 'show'])->name('address.show');
    Route::post('/address', [AddressController::class, 'save'])->name('address.save');
});

// Admin
Route::middleware(['auth.custom','admin'])->prefix('admin')->group(function () {
    Route::get('/',               [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/users',          [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/{user}',   [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/users/{user}',   [AdminController::class, 'updateUser'])->name('admin.users.update');

    Route::get('/products',                [ProductController::class, 'adminIndex'])->name('admin.products.index');
    Route::get('/products/create',         [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/products',               [ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/products/{product}',      [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{product}',   [ProductController::class, 'destroy'])->name('admin.products.destroy');

    Route::get('/payments', [AdminController::class, 'payments'])->name('admin.payments');

    Route::get('/reviews',           [AdminController::class, 'reviews'])->name('admin.reviews.index');
    Route::delete('/reviews/{review}', [AdminController::class, 'destroyReview'])->name('admin.reviews.destroy');
});
