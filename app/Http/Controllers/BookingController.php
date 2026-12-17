<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Service\BookingService;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;


class BookingController extends Controller

{
    public function cancel(Request $request, Booking $booking, BookingService $bookingService): JsonResponse
    {
        $bookingService->cancel($request->user(), $booking);

        return response()->json([
            'message' => 'Your booking was cancelled.',
            'status' => 'cancelled',
        ]);
    }
    public function index(Request $request): View
    {
        $bookings = $request->user()
            ->bookings()
            ->with('item')
            ->latest()
            ->paginate(10);
        return view('bookings.index', ['bookings'=>$bookings]);
    }
    public function store(
        Request $request,
        Item $item,
        BookingService $bookingService
    ): JsonResponse {
        $booking = $bookingService->book($request->user(), $item);

        return response()->json([
            'message' => 'Item reserved. Please collect it within 3 days.',
            'status' => $booking->status,
        ]);
    }
}
