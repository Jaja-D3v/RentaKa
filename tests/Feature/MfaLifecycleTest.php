<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use App\Services\TotpService;
use Tests\TestCase;

class MfaLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private function mfaUser(string $role = 'TENANT', string $recovery = 'ABCD1234'): User
    {
        return User::factory()->create(['role' => $role, 'status' => 'active', 'mfa_secret' => 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567', 'mfa_confirmed_at' => now(), 'mfa_recovery_codes' => json_encode([Hash::make($recovery)])]);
    }

    private function currentTotp(string $secret): string
    {
        $method = new \ReflectionMethod(TotpService::class, 'code');
        $method->setAccessible(true);
        return $method->invoke(new TotpService(), $secret, intdiv(time(), 30));
    }

    public function test_enrollment_requires_valid_totp_and_stores_an_encrypted_secret(): void
    {
        $user = User::factory()->create(['role' => 'TENANT', 'status' => 'active']);
        $secret = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $this->actingAs($user)->withSession(['mfa_enrollment_secret' => $secret, 'mfa_enrollment_expires_at' => now()->addMinutes(10)])->post(route('mfa.enroll.confirm'), ['code' => '000000'])->assertStatus(422);
        $this->actingAs($user)->withSession(['mfa_enrollment_secret' => $secret, 'mfa_enrollment_expires_at' => now()->addMinutes(10)])->post(route('mfa.enroll.confirm'), ['code' => $this->currentTotp($secret)])->assertOk();
        $this->assertNotSame($secret, $user->fresh()->getRawOriginal('mfa_secret'));
    }

    public function test_totp_time_step_cannot_be_replayed(): void
    {
        $user = $this->mfaUser();
        $code = $this->currentTotp($user->mfa_secret);
        $this->actingAs($user)->post(route('mfa.verify'), ['code' => $code])->assertRedirect(route('dashboard'));
        $this->actingAs($user)->post(route('mfa.verify'), ['code' => $code])->assertSessionHasErrors('code');
    }

    public function test_recovery_code_can_complete_challenge_only_once(): void
    {
        $user = $this->mfaUser();
        $this->actingAs($user)->post(route('mfa.verify'), ['code' => 'ABCD1234'])->assertRedirect(route('dashboard'));
        $this->assertDatabaseMissing('users', ['id' => $user->id, 'mfa_recovery_codes' => json_encode([Hash::make('ABCD1234')])]);
        $this->actingAs($user)->post(route('mfa.verify'), ['code' => 'ABCD1234'])->assertSessionHasErrors('code');
    }

    public function test_authenticated_user_can_regenerate_recovery_codes_and_old_codes_are_invalidated(): void
    {
        $user = $this->mfaUser('TENANT', 'OLD-CODE');
        $this->actingAs($user)->withSession(['mfa_verified_user_id' => $user->id])->post(route('mfa.recovery-codes.regenerate'), ['password' => 'password', 'code' => 'OLD-CODE'])->assertOk();
        $this->actingAs($user)->post(route('mfa.verify'), ['code' => 'OLD-CODE'])->assertSessionHasErrors('code');
        $this->assertDatabaseHas('security_events', ['event_type' => 'mfa_recovery_codes_regenerated']);
    }

    public function test_tenant_can_disable_mfa_after_password_and_recovery_verification(): void
    {
        $user = $this->mfaUser('TENANT', 'DISABLE1');
        $this->actingAs($user)->withSession(['mfa_verified_user_id' => $user->id])->post(route('mfa.disable.confirm'), ['password' => 'password', 'code' => 'DISABLE1'])->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', ['id' => $user->id, 'mfa_secret' => null, 'mfa_confirmed_at' => null]);
    }

    public function test_super_admin_cannot_disable_mfa(): void
    {
        $user = $this->mfaUser('SUPER_ADMIN', 'ADMIN001');
        $this->actingAs($user)->withSession(['mfa_verified_user_id' => $user->id])->post(route('mfa.disable.confirm'), ['password' => 'password', 'code' => 'ADMIN001'])->assertSessionHasErrors('code');
        $this->assertNotNull($user->fresh()->mfa_secret);
    }
}
