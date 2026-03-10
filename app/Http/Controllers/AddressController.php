<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Address;
use App\Models\User;

class AddressController extends Controller {
    public function show() {
        $authUser = User::with('address')->find(session('user_id'));
        return view('address.show', compact('authUser'));
    }

    public function save(Request $request) {
        Address::updateOrCreate(
            ['user_id' => session('user_id')],
            ['city' => $request->city, 'street' => $request->street, 'postal_code' => $request->postal_code, 'country' => $request->country]
        );
        return back()->with('success', 'Address saved.');
    }
}
