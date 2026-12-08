<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use App\Service\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Validation\ValidationException;

class BookingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_book_an_available_approved_item(): void
    {
        $this->freezeTime();

        $donor = User::factory()->create();
        $borrower = User::factory()->create();

        $item = new Item();
        $item->user_id = $donor->id;
        $item->title = 'Kettle';
        $item->description = 'An electric kettle.';
        $item->photo_path = 'items/test-kettle.jpg';
        $item->status = 'approved';
        $item->save();

        $service = new BookingService();

        $booking = $service->book($borrower, $item);

        $this->assertDatabaseCount('bookings', 1);

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'user_id' => $borrower->id,
            'item_id' => $item->id,
            'status' => 'active',
            'expires_at' => now()->addHours(72)->format('Y-m-d H:i:s'),
        ]);
    }
    public function test_an_already_reserved_item_cannot_be_booked_again(): void
    {
    $this->freezeTime();

    $donor = User::factory()->create();
    $firstBorrower = User::factory()->create();
    $secondBorrower = User::factory()->create();

    $item = $this->createApprovedItem($donor);
    $service = new BookingService();

    $service->book($firstBorrower, $item);

    try {
        $service->book($secondBorrower, $item);

        $this->fail('A second booking should have been rejected.');
    } catch (ValidationException $exception) {
        $this->assertSame(
            ['This item is already reserved.'],
            $exception->errors()['booking']
        );
    }

    $this->assertDatabaseCount('bookings', 1);
    }

    public function test_user_cannot_have_a_fourth_current_booking(): void
{
    $this->freezeTime();

    $donor = User::factory()->create();
    $borrower = User::factory()->create();
    $service = new BookingService();

    $items = [
        $this->createApprovedItem($donor),
        $this->createApprovedItem($donor),
        $this->createApprovedItem($donor),
    ];

    foreach ($items as $item) {
        $service->book($borrower, $item);
    }

    $fourthItem = $this->createApprovedItem($donor);

    try {
        $service->book($borrower, $fourthItem);

        $this->fail('A fourth booking should have been rejected.');
    } catch (ValidationException $exception) {
        $this->assertSame(
            ['You already have three current bookings.'],
            $exception->errors()['booking']
        );
    }

    $this->assertDatabaseCount('bookings', 3);
}

    private function createApprovedItem(User $donor): Item
    {
    $item = new Item();
    $item->user_id = $donor->id;
    $item->title = 'Kettle';
    $item->description = 'An electric kettle.';
    $item->photo_path = 'items/test-kettle.jpg';
    $item->status = 'approved';
    $item->save();

    return $item;
    }
}