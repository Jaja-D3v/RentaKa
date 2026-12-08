<?php

namespace Tests\Feature;

use App\Models\Landlord;
use App\Models\LandlordMembership;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkspaceIsolationTest extends TestCase
{
    use RefreshDatabase;
    public function test_landlord_cannot_view_another_workspace_property(): void
    {
        $a = User::factory()->create(['role' => 'ADMIN', 'status' => 'active']);
        $b = User::factory()->create(['role' => 'ADMIN', 'status' => 'active']);
        $la = Landlord::create(['business_name' => 'A', 'status' => 'active']);
        $lb = Landlord::create(['business_name' => 'B', 'status' => 'active']);
        LandlordMembership::create(['user_id' => $a->id, 'landlord_id' => $la->id, 'membership_role' => 'ADMIN']);
        LandlordMembership::create(['user_id' => $b->id, 'landlord_id' => $lb->id, 'membership_role' => 'ADMIN']);
        Property::create(['landlord_id' => $lb->id, 'name' => 'Private', 'address' => '1 Test', 'city' => 'Manila']);
        $this->actingAs($a)->get('/landlord/properties')->assertOk()->assertDontSee('Private');
    }
}
