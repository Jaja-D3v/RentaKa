<?php

namespace Tests\Feature;

use App\Models\Landlord;
use App\Models\LandlordMembership;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_without_mfa_cannot_open_security_center(): void
    {
        $admin = User::factory()->create(['role' => 'SUPER_ADMIN', 'status' => 'active']);
        $this->actingAs($admin)->get(route('admin.security'))->assertRedirect(route('mfa.enroll'));
    }

    public function test_mfa_configured_super_admin_can_suspend_landlord_and_action_is_audited(): void
    {
        $admin = User::factory()->create(['role' => 'SUPER_ADMIN', 'status' => 'active', 'mfa_secret' => 'configured-secret', 'mfa_confirmed_at' => now()]);
        $owner = User::factory()->create(['role' => 'ADMIN', 'status' => 'active']);
        $landlord = Landlord::create(['business_name' => 'Workspace', 'status' => 'active']);
        LandlordMembership::create(['user_id' => $owner->id, 'landlord_id' => $landlord->id, 'membership_role' => 'ADMIN']);

        $this->actingAs($admin)->withSession(['mfa_verified_user_id' => $admin->id])->patch(route('admin.landlords.update', $landlord), ['status' => 'suspended', 'reason' => 'Acceptance test'])->assertRedirect();

        $this->assertDatabaseHas('landlords', ['id' => $landlord->id, 'status' => 'suspended']);
        $this->assertDatabaseHas('users', ['id' => $owner->id, 'status' => 'suspended']);
        $this->assertDatabaseHas('activity_logs', ['landlord_id' => $landlord->id, 'action' => 'admin.landlord.suspended']);
        $this->assertDatabaseHas('security_events', ['event_type' => 'admin_landlord_status_changed']);
    }
}
