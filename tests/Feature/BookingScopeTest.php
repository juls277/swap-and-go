<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;


class BookingScopeTest extends TestCase
{
    use RefreshDatabase;
    public function test_current_only_includes_active_unexpired_bookings(): void
    {
        $this->freezeTime();

        $user = User::factory()->create();

        $item = new Item();
        $item->user_id = $user->id;
        $item->title='Kettle';
        $item->description = 'An electric kettle';
        $item->photo_path = 'items/test-kettle.jpg';
        $item->status = 'approved';
        $item->save();

        //this booking should be included 
        $currentBooking = new Booking();
        $currentBooking->user_id = $user->id;
        $currentBooking->item_id = $item->id;
        $currentBooking->status = 'active';
        $currentBooking->expires_at = now()->addDays(3);
        $currentBooking->save();

        //this booking should be excluded: its deadline passed.
        // This booking should be excluded: its deadline passed.
        $overdueBooking = new Booking();
        $overdueBooking->user_id = $user->id;
        $overdueBooking->item_id = $item->id;
        $overdueBooking->status = 'active';
        $overdueBooking->expires_at = now()->subDay();
        $overdueBooking->save();

        //this booking should be excluded: it was cancelled.
        $cancelledBooking = new Booking();
        $cancelledBooking->user_id = $user->id;
        $cancelledBooking->item_id = $item->id;
        $cancelledBooking->status = 'cancelled';
        $cancelledBooking->expires_at = now()->addDays(3);
        $cancelledBooking->save();

        $actualIds = Booking::query()
            ->current()
            ->pluck('id')
            ->all();

        $this->assertSame(
            [$currentBooking->id],
            $actualIds
        );

    }
}
