<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class AdminMiddleware {
    public function handle(Request $request, Closure $next) {
        $user = User::with('roles')->find(session('user_id'));
        if (!$user || !$user->isAdmin()) abort(403);
        return $next($request);
    }
}
