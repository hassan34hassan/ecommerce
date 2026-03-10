<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class AuthMiddleware {
    public function handle(Request $request, Closure $next) {
        if (!session('user_id')) return redirect()->route('login');
        $user = User::find(session('user_id'));
        if (!$user || $user->is_suspended) { session()->flush(); return redirect()->route('login'); }
        return $next($request);
    }
}
