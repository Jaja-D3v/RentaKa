<?php

namespace App\Http\Controllers;

use App\Models\Landlord;
use App\Models\LandlordMembership;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }
    public function store(Request $r)
    {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (!Auth::attempt($data, $r->boolean('remember'))) {
            DB::table('authentication_logs')->insert(['event'=>'login_failed','ip_address'=>$r->ip(),'user_agent'=>str($r->userAgent())->limit(255),'correlation_id'=>$r->attributes->get('correlation_id'),'created_at'=>now(),'updated_at'=>now()]);
            if ($r->expectsJson()) return response()->json(['message' => 'Invalid username or password.'], 422);
            return back()->withErrors(['email' => 'Invalid sign-in details.'])->onlyInput('email');
        }
        if ($r->user()->status !== 'active') {
            Auth::logout();
            if ($r->expectsJson()) return response()->json(['message' => 'Invalid username or password.'], 422);
            return back()->withErrors(['email' => 'This account is not active.']);
        }
        $r->session()->regenerate();
        DB::table('authentication_logs')->insert(['user_id'=>$r->user()->id,'event'=>'login_success','ip_address'=>$r->ip(),'user_agent'=>str($r->userAgent())->limit(255),'correlation_id'=>$r->attributes->get('correlation_id'),'created_at'=>now(),'updated_at'=>now()]);
        $redirect = $r->user()->mfa_confirmed_at ? route('mfa.challenge') : ($r->user()->isSuperAdmin() ? route('mfa.enroll') : route('dashboard'));
        if ($r->expectsJson()) return response()->json(['redirect' => $redirect]);
        return redirect()->to($redirect);
    }
    public function destroy(Request $r)
    {
        DB::table('authentication_logs')->insert(['user_id'=>$r->user()->id,'event'=>'logout','ip_address'=>$r->ip(),'user_agent'=>str($r->userAgent())->limit(255),'correlation_id'=>$r->attributes->get('correlation_id'),'created_at'=>now(),'updated_at'=>now()]);
        Auth::logout();
        $r->session()->forget(['mfa_verified_user_id', 'mfa_enrollment_secret', 'mfa_enrollment_expires_at', 'mfa_replacement_authorized']);
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/');
    }
    public function landlordForm()
    {
        return redirect()->route('login', ['mode' => 'application']);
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
