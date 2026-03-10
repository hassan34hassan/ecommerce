<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','VAULT')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/css/app.css" rel="stylesheet">
</head>
<body>

@php $authUser = session('user_id') ? \App\Models\User::with('roles')->find(session('user_id')) : null; @endphp
@php $cartCount = count(session('cart', [])); @endphp

<div class="site-wrapper">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <a href="{{ route('products.index') }}">VAULT</a>
            <span>Premium Goods</span>
        </div>

        @if($authUser?->isAdmin())
            <div class="sidebar-section">Admin</div>
            <a href="{{ route('admin.dashboard') }}"       class="sidebar-link"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a href="{{ route('admin.users') }}"           class="sidebar-link"><i class="bi bi-people-fill"></i> Users</a>
            <a href="{{ route('admin.products.index') }}"  class="sidebar-link"><i class="bi bi-box-seam-fill"></i> Products</a>
            <a href="{{ route('admin.payments') }}"        class="sidebar-link"><i class="bi bi-credit-card-fill"></i> Payments</a>
            <a href="{{ route('admin.reviews.index') }}"   class="sidebar-link"><i class="bi bi-star-fill"></i> Reviews</a>
            <div class="sidebar-section">Store</div>
        @else
            <div class="sidebar-section">Menu</div>
        @endif

        <a href="{{ route('products.index') }}" class="sidebar-link"><i class="bi bi-shop"></i> Shop</a>

        @if($authUser && !$authUser->isAdmin())
            <a href="{{ route('cart.index') }}" class="sidebar-link">
                <i class="bi bi-bag-fill"></i> Cart
                @if($cartCount > 0)<span class="cart-pill">{{ $cartCount }}</span>@endif
            </a>
            <a href="{{ route('orders.index') }}"  class="sidebar-link"><i class="bi bi-receipt"></i> Orders</a>
            <a href="{{ route('address.show') }}"  class="sidebar-link"><i class="bi bi-geo-alt-fill"></i> Address</a>
        @endif

        <div class="sidebar-footer">
            @if($authUser)
                <div class="sidebar-username">{{ $authUser->name }}</div>
                <div class="sidebar-role">{{ $authUser->isAdmin() ? 'Administrator' : 'Member' }}</div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-outline btn-full" style="font-size:.72rem;padding:.35rem;">Sign Out</button>
                </form>
            @else
                <a href="{{ route('login') }}"    class="btn-outline btn-full mb-1" style="color:#fff;border-color:rgba(255,255,255,.3);font-size:.72rem;padding:.35rem;">Sign In</a>
                <a href="{{ route('register') }}" class="btn-rust btn-full"          style="font-size:.72rem;padding:.35rem;">Register</a>
            @endif
        </div>
    </aside>

    <!-- MAIN -->
    <div class="main-content">
        <div class="topbar">
            <h1 class="topbar-title">@yield('page-title','Shop')</h1>
            @if($authUser && !$authUser->isAdmin() && $cartCount > 0)
                <a href="{{ route('cart.index') }}" style="font-size:.82rem;color:#7a6a58;text-decoration:none;">
                    <i class="bi bi-bag"></i> {{ $cartCount }} item{{ $cartCount > 1 ? 's' : '' }}
                </a>
            @endif
        </div>

        <div class="page-body">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if(session('error'))  <div class="alert alert-error">{{ session('error') }}</div>@endif

            @yield('content')
        </div>
    </div>
</div>

@stack('scripts')
</body>
</html>
