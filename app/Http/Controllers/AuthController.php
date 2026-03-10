<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class AuthController extends Controller {
    public function showLogin()    { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }

    public function login(Request $request) {
        $user = User::where('email', $request->email)->first();
        session(['user_id' => $user->id]);
        return $user->isAdmin() ? redirect()->route('admin.dashboard') : redirect()->route('products.index');
    }

    public function register(Request $request) {
        $user = User::create(['name' => $request->name, 'email' => $request->email, 'password' => Hash::make($request->password)]);
        $user->roles()->attach(Role::where('name','client')->first()->id);
        session(['user_id' => $user->id]);
        return redirect()->route('products.index');
    }

    public function logout() {
        session()->flush();
        return redirect()->route('login');
    }
}
