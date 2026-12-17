<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_javascript_booking_returns_json_and_saves_the_reservation(): void
    {
        $this->freezeTime();
        $borrower = User::factory()->create();
        $item = $this->createApprovedItem();

        $this->actingAs($borrower)
            ->postJson(route('bookings.store', $item))
            ->assertOk()
            ->assertJsonPath('message', 'Item reserved. Please collect it within 3 days.')
            ->assertJsonPath('status', 'active')
            ->assertHeaderMissing('Location');

        $this->assertDatabaseHas('bookings', [
            'user_id' => $borrower->id,
            'item_id' => $item->id,
            'status' => 'active',
            'expires_at' => now()->addHours(72)->format('Y-m-d H:i:s'),
        ]);
    }

    public function test_duplicate_booking_returns_a_json_validation_error_without_another_reservation(): void
    {
        $firstBorrower = User::factory()->create();
        $secondBorrower = User::factory()->create();
        $item = $this->createApprovedItem();

        $this->actingAs($firstBorrower)
            ->postJson(route('bookings.store', $item))
            ->assertOk();

        $this->actingAs($secondBorrower)
            ->postJson(route('bookings.store', $item))
            ->assertUnprocessable()
            ->assertJsonPath('errors.booking.0', 'This item is already reserved.')
            ->assertHeaderMissing('Location');

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_guest_javascript_booking_is_rejected_without_a_redirect(): void
    {
        $item = $this->createApprovedItem();

        $this->postJson(route('bookings.store', $item))
            ->assertUnauthorized()
            ->assertHeaderMissing('Location');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_pending_item_cannot_be_booked(): void
    {
        $borrower = User::factory()->create();
        $item = $this->createApprovedItem();
        $item->status = 'pending';
        $item->save();

        $this->actingAs($borrower)
            ->postJson(route('bookings.store', $item))
            ->assertUnprocessable()
            ->assertJsonPath('errors.booking.0', 'This item is not approved for booking.')
            ->assertHeaderMissing('Location');

        $this->assertDatabaseCount('bookings', 0);
    }

    private function createApprovedItem(): Item
    {
        $item = new Item();
        $item->user_id = User::factory()->create()->id;
        $item->title = 'Kettle';
        $item->description = 'An electric kettle.';
        $item->photo_path = 'items/test-kettle.jpg';
        $item->status = 'approved';
        $item->save();

        return $item;
    }
}
