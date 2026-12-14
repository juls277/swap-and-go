<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Service\BookingService;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;


class BookingController extends Controller

{
    public function cancel(Request $request, Booking $booking, BookingService $bookingService):Redirectresponse{
        $bookingService->cancel($request->user(), $booking);
        return redirect()
            ->route('bookings.index')
            ->with('success','Your booking was cancelled.');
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
    ): RedirectResponse {
        $bookingService->book($request->user(), $item);

        return redirect()
            ->route('items.index')
            ->with('success', 'Item reserved. Please collect it within 3 days.');
    }
}