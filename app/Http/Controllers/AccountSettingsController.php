<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AccountSettingsController extends Controller
{
    public function edit(Request $request)
    {
        return view('account.settings', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => ['required', 'string'],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
        ]);
        abort_unless(Hash::check($data['current_password'], $user->password), 422, 'The current password is invalid.');

        $changes = ['name' => $data['name'], 'email' => $data['email']];
        if (!empty($data['password'])) {
            $changes['password'] = Hash::make($data['password']);
        }
        $user->update($changes);
        DB::table('authentication_logs')->insert([
            'user_id' => $user->id,
            'event' => 'account_settings_updated',
            'ip_address' => $request->ip(),
            'user_agent' => str($request->userAgent())->limit(255),
            'correlation_id' => $request->attributes->get('correlation_id'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return back()->with('status', 'Account settings updated.');
    }
}
