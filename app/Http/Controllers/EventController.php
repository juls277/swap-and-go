<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function show(Request $request, Event $event): View
    {
        abort_unless($event->isPublished(), 404);

        return view('events.show', [
            'event' => $event,
            'application' => $event->applications()->where('user_id', $request->user()->id)->first(),
            'timezone' => config('calendar.timezone'),
        ]);
    }
}
