<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SecurityEventService;
use App\Services\TotpService;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MfaController extends Controller
{
    public function enroll(Request $request, TotpService $totp)
    {
        $user = $request->user();
        if ($user->mfa_confirmed_at && !$request->session()->pull('mfa_replacement_authorized', false)) return redirect()->route('dashboard');
        $secret = $request->session()->get('mfa_enrollment_secret');
        if (!$secret || now()->greaterThan($request->session()->get('mfa_enrollment_expires_at', now()->subSecond()))) {
            $secret = $totp->generateSecret(); $request->session()->put('mfa_enrollment_secret', $secret); $request->session()->put('mfa_enrollment_expires_at', now()->addMinutes(15));
        }
        $uri = $totp->provisioningUri($user->email, $secret);
        $qr = (new PngWriter())->write(new QrCode(data: $uri, size: 240))->getDataUri();
        return view('auth.mfa-enroll', compact('uri', 'secret', 'qr'));
    }

    public function confirmEnrollment(Request $request, TotpService $totp, SecurityEventService $security)
    {
        $request->validate(['code' => 'required|digits:6']); $secret = $request->session()->get('mfa_enrollment_secret');
        abort_unless($secret && now()->lessThanOrEqualTo($request->session()->get('mfa_enrollment_expires_at')), 422, 'Enrollment has expired. Start again.');
        abort_unless($totp->matchingStep($secret, (string) $request->input('code')) !== null, 422, 'Invalid verification code.');
        $codes = $totp->recoveryCodes();
        $request->user()->update(['mfa_secret' => $secret, 'mfa_recovery_codes' => json_encode($totp->hashRecoveryCodes($codes)), 'mfa_confirmed_at' => now(), 'mfa_last_verified_at' => now(), 'mfa_last_totp_step' => null]);
        $request->session()->forget(['mfa_enrollment_secret', 'mfa_enrollment_expires_at']); $request->session()->put('mfa_verified_user_id', $request->user()->id); $request->session()->regenerate();
        $security->record($request, 'mfa_enrolled', 'informational', 'Multi-factor authentication enrolled.');
        return view('auth.mfa-recovery-codes', compact('codes'));
    }

    public function challenge() { return view('auth.mfa-challenge'); }

    public function verify(Request $request, TotpService $totp, SecurityEventService $security)
    {
        $request->validate(['code' => 'required|string|max:32']);
        if (!$this->verifyFactor($request->user(), (string) $request->input('code'), $totp)) { $security->record($request, 'mfa_verification_failed', 'medium', 'Invalid MFA verification attempt.'); return back()->withErrors(['code' => 'Invalid verification code.']); }
        $request->user()->update(['mfa_last_verified_at' => now()]); $request->session()->put('mfa_verified_user_id', $request->user()->id); $request->session()->regenerate();
        $security->record($request, 'mfa_verified', 'informational', 'MFA challenge completed.'); return redirect()->intended(route('dashboard'));
    }

    public function recoveryForm() { return view('auth.mfa-regenerate'); }
    public function regenerateRecoveryCodes(Request $request, TotpService $totp, SecurityEventService $security)
    {
        $request->validate(['password' => 'required|string', 'code' => 'required|string|max:32']); $user = $request->user();
        if (!Hash::check($request->input('password'), $user->password) || !$this->verifyFactor($user, (string) $request->input('code'), $totp)) return back()->withErrors(['code' => 'Unable to verify this request.']);
        $codes = $totp->recoveryCodes(); $user->update(['mfa_recovery_codes' => json_encode($totp->hashRecoveryCodes($codes))]);
        $security->record($request, 'mfa_recovery_codes_regenerated', 'informational', 'MFA recovery codes regenerated.'); return view('auth.mfa-recovery-codes', compact('codes'));
    }

    public function disableForm() { return view('auth.mfa-disable'); }
    public function disable(Request $request, TotpService $totp, SecurityEventService $security)
    {
        $request->validate(['password' => 'required|string', 'code' => 'required|string|max:32']); $user = $request->user();
        if ($user->isSuperAdmin()) return back()->withErrors(['code' => 'Super Admin MFA cannot be disabled. Replace the authenticator instead.']);
        if (!Hash::check($request->input('password'), $user->password) || !$this->verifyFactor($user, (string) $request->input('code'), $totp)) return back()->withErrors(['code' => 'Unable to verify this request.']);
        $user->update(['mfa_secret' => null, 'mfa_recovery_codes' => null, 'mfa_confirmed_at' => null, 'mfa_last_verified_at' => null, 'mfa_last_totp_step' => null]); $request->session()->forget('mfa_verified_user_id');
        $security->record($request, 'mfa_disabled', 'medium', 'Multi-factor authentication disabled after reauthentication.'); return redirect()->route('dashboard')->with('status', 'MFA has been disabled.');
    }

    public function replace(Request $request, TotpService $totp, SecurityEventService $security)
    {
        $request->validate(['password' => 'required|string', 'code' => 'required|string|max:32']); $user = $request->user();
        if (!Hash::check($request->input('password'), $user->password) || !$this->verifyFactor($user, (string) $request->input('code'), $totp)) return back()->withErrors(['code' => 'Unable to verify this request.']);
        $request->session()->put('mfa_replacement_authorized', true); $security->record($request, 'mfa_replacement_started', 'medium', 'Authenticator replacement authorized.'); return redirect()->route('mfa.enroll');
    }

    private function verifyFactor(User $user, string $code, TotpService $totp): bool
    {
        return DB::transaction(function () use ($user, $code, $totp) {
            $user = User::lockForUpdate()->findOrFail($user->id); $step = $totp->matchingStep((string) $user->mfa_secret, $code);
            if ($step !== null) { if ((int) $user->mfa_last_totp_step === $step) return false; $user->update(['mfa_last_totp_step' => $step]); return true; }
            $codes = json_decode($user->mfa_recovery_codes ?: '[]', true); foreach ($codes as $index => $hash) if (Hash::check(strtoupper($code), $hash)) { unset($codes[$index]); $user->update(['mfa_recovery_codes' => json_encode(array_values($codes))]); return true; }
            return false;
        });
    }
}
