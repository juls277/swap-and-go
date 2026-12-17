<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Service\BookingService;
use Illuminate\Http\JsonResponse;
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
    ): JsonResponse {
        $bookingService->release($request->user(), $booking);

        return response()->json([
            'message' => 'Pickup confirmed.',
            'status' => 'collected',
        ]);
    }
}
