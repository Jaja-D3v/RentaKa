<?php

namespace Tests\Feature;

use App\Models\ApartmentListing;
use App\Models\ApartmentUnit;
use App\Models\Landlord;
use App\Models\LandlordMembership;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApartmentImageFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function fixture(): array
    {
        $landlord = Landlord::create(['business_name' => 'Photo Workspace', 'status' => 'active']);
        $owner = User::factory()->create(['role' => 'ADMIN', 'status' => 'active']);
        LandlordMembership::create(['landlord_id' => $landlord->id, 'user_id' => $owner->id, 'membership_role' => 'ADMIN', 'status' => 'active']);
        $property = Property::create(['landlord_id' => $landlord->id, 'name' => 'Photo Property', 'address' => '1 Test Street', 'city' => 'Makati', 'status' => 'active']);
        $unit = ApartmentUnit::create(['landlord_id' => $landlord->id, 'property_id' => $property->id, 'unit_code' => 'PHOTO-101', 'monthly_rent_centavos' => 2000000, 'availability_status' => 'available', 'description' => "Bright unit.\nNear transport."]);

        return compact('landlord', 'owner', 'property', 'unit');
    }

    public function test_landlord_can_upload_multiple_images_and_they_are_served_from_the_media_route(): void
    {
        Storage::fake('public');
        $f = $this->fixture();

        $this->actingAs($f['owner'])->withSession(['landlord_id' => $f['landlord']->id, 'mfa_verified_user_id' => $f['owner']->id])
            ->post(route('landlord.units.images.store', $f['unit']), [
                'images' => [UploadedFile::fake()->image('living-room.jpg', 640, 480), UploadedFile::fake()->image('bedroom.png', 640, 480)],
                'alt_text' => 'Apartment interior',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseCount('apartment_images', 2);
        $images = $f['unit']->fresh()->images;
        $this->assertTrue($images->first()->is_primary);
        $images->each(fn ($image) => Storage::disk('public')->assertExists($image->path));

        $this->actingAs($f['owner'])->withSession(['landlord_id' => $f['landlord']->id, 'mfa_verified_user_id' => $f['owner']->id])
            ->post(route('landlord.units.images.store', $f['unit']), ['images' => [UploadedFile::fake()->image('living-room.jpg', 640, 480)]])
            ->assertRedirect();
        $this->assertDatabaseCount('apartment_images', 3);

        $listing = ApartmentListing::create(['landlord_id' => $f['landlord']->id, 'apartment_unit_id' => $f['unit']->id, 'title' => 'Photo listing', 'publication_status' => 'published', 'moderated' => true]);
        $this->get(route('media.apartments.show', $images->first()))->assertOk();
        $this->get(route('listings.show', $listing))
            ->assertOk()
            ->assertSee('About this home')
            ->assertSee('Landlord contact')
            ->assertSeeInOrder(['data-gallery', 'data-gallery-dialog', 'data-gallery-images']);
    }

    public function test_invalid_upload_returns_a_validation_error_without_creating_an_image_record(): void
    {
        Storage::fake('public');
        $f = $this->fixture();

        $this->actingAs($f['owner'])->withSession(['landlord_id' => $f['landlord']->id, 'mfa_verified_user_id' => $f['owner']->id])
            ->post(route('landlord.units.images.store', $f['unit']), ['images' => [UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf')]])
            ->assertRedirect()
            ->assertSessionHasErrors('images.0');

        $this->assertDatabaseCount('apartment_images', 0);
    }
}
