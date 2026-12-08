<?php

namespace App\Http\Controllers;

use App\Models\Landlord;
use App\Models\LandlordMembership;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }
    public function store(Request $r)
    {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (!Auth::attempt($data, $r->boolean('remember'))) return back()->withErrors(['email' => 'Invalid sign-in details.'])->onlyInput('email');
        $r->session()->regenerate();
        return redirect()->route('dashboard');
    }
    public function destroy(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/');
    }
    public function landlordForm()
    {
        return view('auth.landlord-register');
    }
    public function landlordStore(Request $r)
    {
        $d = $r->validate(['name' => 'required|string|max:100', 'email' => 'required|email|unique:users', 'password' => 'required|string|min:12|confirmed', 'business_name' => 'required|string|max:120']);
        $u = User::create(['name' => $d['name'], 'email' => $d['email'], 'password' => Hash::make($d['password']), 'role' => 'ADMIN', 'status' => 'pending']);
        $l = Landlord::create(['business_name' => $d['business_name']]);
        LandlordMembership::create(['user_id' => $u->id, 'landlord_id' => $l->id, 'membership_role' => 'ADMIN', 'status' => 'active']);
        return redirect()->route('login')->with('status', 'Application submitted. A Super Admin must approve it before sign-in.');
    }
}
