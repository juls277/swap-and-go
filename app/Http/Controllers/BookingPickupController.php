<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Service\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
class BookingPickupController extends Controller
{
    //index
    public function index():View {
        $bookings = Booking::query()
            ->current()
            ->with(['user','item'])
            ->orderBy('expires_at')
            ->paginate(10);
        return view('moderation.bookings.index', [
            'bookings' => $bookings,
        ]);
    }


    //confirm 
    public function confirm(
        Request $request,
        Booking $booking,
        BookingService $bookingService
    ): RedirectResponse {
        $bookingService->release($request->user(), $booking);

        return redirect()
            ->route('moderation.bookings.index')
            ->with('success', 'Pickup confirmed.');
    }
}
