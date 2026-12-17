<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BookingActionRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_cancel_a_booking_without_a_redirect(): void
    {
        $borrower = User::factory()->create();
        $booking = $this->createActiveBooking($borrower);

        $this->actingAs($borrower)
            ->patchJson(route('bookings.cancel', $booking))
            ->assertOk()
            ->assertJsonPath('message', 'Your booking was cancelled.')
            ->assertJsonPath('status', 'cancelled')
            ->assertHeaderMissing('Location');

        $this->assertSame('cancelled', $booking->fresh()->status);

        $this->patchJson(route('bookings.cancel', $booking))
            ->assertUnprocessable()
            ->assertJsonPath('errors.booking.0', 'This booking is no longer active.');

        $this->get(route('items.index'))
            ->assertOk()
            ->assertViewHas('items', fn ($items) => ! $items->first()->is_reserved);
    }

    public function test_another_user_cannot_cancel_the_booking(): void
    {
        $borrower = User::factory()->create();
        $otherUser = User::factory()->create();
        $booking = $this->createActiveBooking($borrower);

        $this->actingAs($otherUser)
            ->patchJson(route('bookings.cancel', $booking))
            ->assertForbidden()
            ->assertHeaderMissing('Location');

        $this->assertSame('active', $booking->fresh()->status);
    }

    public function test_expired_booking_cannot_be_cancelled(): void
    {
        $borrower = User::factory()->create();
        $booking = $this->createActiveBooking($borrower);
        $booking->expires_at = now()->subMinute();
        $booking->save();

        $this->actingAs($borrower)
            ->patchJson(route('bookings.cancel', $booking))
            ->assertUnprocessable()
            ->assertJsonPath('errors.booking.0', 'This booking is no longer active.');

        $this->assertSame('active', $booking->fresh()->status);
    }

    public function test_moderator_can_confirm_pickup_without_a_redirect(): void
    {
        $borrower = User::factory()->create();
        $moderator = User::factory()->create(['role' => 'moderator']);
        $booking = $this->createActiveBooking($borrower);

        $this->actingAs($moderator)
            ->patchJson(route('moderation.bookings.confirm', $booking))
            ->assertOk()
            ->assertJsonPath('message', 'Pickup confirmed.')
            ->assertJsonPath('status', 'collected')
            ->assertHeaderMissing('Location');

        $this->assertSame('collected', $booking->fresh()->status);

        $this->patchJson(route('moderation.bookings.confirm', $booking))
            ->assertUnprocessable()
            ->assertJsonPath('errors.booking.0', 'This booking is no longer active.');

        $this->get(route('moderation.bookings.index'))
            ->assertOk()
            ->assertViewHas('bookings', fn ($bookings) => $bookings->isEmpty());

        $this->get(route('items.index'))
            ->assertOk()
            ->assertViewHas('items', fn ($items) => $items->isEmpty());
    }

    public function test_student_cannot_confirm_pickup(): void
    {
        $borrower = User::factory()->create(['role' => 'student']);
        $booking = $this->createActiveBooking($borrower);

        $this->actingAs($borrower)
            ->patchJson(route('moderation.bookings.confirm', $booking))
            ->assertForbidden()
            ->assertHeaderMissing('Location');

        $this->assertSame('active', $booking->fresh()->status);
    }

    public function test_expired_booking_cannot_be_collected(): void
    {
        $borrower = User::factory()->create();
        $moderator = User::factory()->create(['role' => 'moderator']);
        $booking = $this->createActiveBooking($borrower);
        $booking->expires_at = now()->subMinute();
        $booking->save();

        $this->actingAs($moderator)
            ->patchJson(route('moderation.bookings.confirm', $booking))
            ->assertUnprocessable()
            ->assertJsonPath('errors.booking.0', 'This booking is no longer active.');

        $this->assertSame('active', $booking->fresh()->status);
    }

    #[DataProvider('protectedBookingActions')]
    public function test_guest_cannot_change_a_booking(string $routeName): void
    {
        $borrower = User::factory()->create();
        $booking = $this->createActiveBooking($borrower);

        $this->patchJson(route($routeName, $booking))
            ->assertUnauthorized()
            ->assertHeaderMissing('Location');

        $this->assertSame('active', $booking->fresh()->status);
    }

    public static function protectedBookingActions(): array
    {
        return [
            'cancel' => ['bookings.cancel'],
            'pickup' => ['moderation.bookings.confirm'],
        ];
    }

    private function createActiveBooking(User $borrower): Booking
    {
        $item = new Item();
        $item->user_id = User::factory()->create()->id;
        $item->title = 'Kettle';
        $item->description = 'An electric kettle.';
        $item->photo_path = 'items/test-kettle.jpg';
        $item->status = 'approved';
        $item->save();

        $booking = new Booking();
        $booking->user_id = $borrower->id;
        $booking->item_id = $item->id;
        $booking->status = 'active';
        $booking->expires_at = now()->addHours(72);
        $booking->save();

        return $booking;
    }
}
