<?php

namespace App\Service;

use App\Models\Item;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class BookingService

{   public function release(User $moderator, Booking $booking): void{
         DB::transaction(function () use ($moderator, $booking):void{
            $lockedOwner = User::query()
                ->lockForUpdate()
                ->findOrFail($booking->user_id);
            $lockedItem = Item::query()
                ->lockForUpdate()
                ->findOrFail($booking->item_id);
            $lockedBooking = Booking::query()
                ->lockForUpdate()
                ->findOrFail($booking->id);
            if (
            $lockedBooking->status !== 'active'
            || $lockedBooking->expires_at->lte(now())) {
            throw ValidationException::withMessages([
                'booking' => 'This booking is no longer active.',
            ]);
        }

            Gate::forUser($moderator)
                ->authorize('giveout_item', $lockedBooking);
            $lockedBooking->status='collected';
            $lockedBooking->save();
        });
}
    



    public function book(User $user, Item $item): Booking
    {
        return DB::transaction(function () use ($user, $item): Booking{
            //retrieve and lock user and item
            $lockedUser = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);
            $lockedItem = Item::query()
                ->lockForUpdate()
                ->findOrFail($item->id);
            //check conditions
            $this->ensureCanBook($lockedUser, $lockedItem);

            $booking = new Booking();
            $booking->user_id = $lockedUser->id;
            $booking->item_id = $lockedItem->id;
            $booking->status = 'active';
            $booking->expires_at = now()->addHours(72);
            $booking->save();

            return $booking;

        });
    }

    public function cancel(User $user, Booking $booking): void 
    {
        DB::transaction(function () use ($user, $booking): void {
            $lockedUser = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);
            Item::query()
                ->lockForUpdate()
                ->FindOrFail($booking->item_id);
            $lockedBooking = Booking::query()
                ->lockForUpdate()
                ->findOrFail($booking->id);
            Gate::forUser($lockedUser)
                ->authorize('cancel', $lockedBooking);
            if (
            $lockedBooking->status !== 'active'
            || $lockedBooking->expires_at->lte(now())
        ) {
            throw ValidationException::withMessages([
                'booking' => 'This booking is no longer active.',
            ]);
        }

        $lockedBooking->status = 'cancelled';
        $lockedBooking->save();
        });
    }
    private function ensureCanBook(User $user, Item $item): void
    {
        if ($item->status !== 'approved') {
            throw ValidationException::withMessages([
                'booking' => 'This item is not approved for booking.',
            ]);
        }
    //actually i yhink i need to remove this
        if ($item->bookings()->where('status', 'collected')->exists()) {
            throw ValidationException::withMessages([
                'booking' => 'This item has already been collected.',
            ]);
        }

        if ($item->bookings()->current()->exists()) {
            throw ValidationException::withMessages([
                'booking' => 'This item is already reserved.',
            ]);
        }

        if ($user->bookings()->current()->count() >= 3) {
            throw ValidationException::withMessages([
                'booking' => 'You already have three current bookings.',
            ]);
        }
    }
}