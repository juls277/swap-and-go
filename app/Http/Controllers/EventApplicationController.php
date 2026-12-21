<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EventApplicationController extends Controller
{
    public function create(Request $request, Event $event): View
    {
        abort_unless($event->isPublished(), 404);

        return view('events.apply', [
            'event' => $event,
            'application' => $event->applications()->where('user_id', $request->user()->id)->first(),
            'timezone' => config('calendar.timezone'),
        ]);
    }

    public function store(Request $request, Event $event): RedirectResponse
    {
        abort_unless($event->isPublished(), 404);

        $validated = $request->validate([
            'motivation' => ['required', 'string', 'max:2000'],
            'skills' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $event, $validated): void {
            // Serialize submissions for this event before checking eligibility and duplicates.
            $lockedEvent = Event::query()->lockForUpdate()->findOrFail($event->id);
            abort_unless($lockedEvent->isPublished(), 404);

            if (! $lockedEvent->acceptsApplications()) {
                throw ValidationException::withMessages([
                    'event' => 'Applications for this event are closed.',
                ]);
            }

            if ($lockedEvent->applications()->where('user_id', $request->user()->id)->exists()) {
                throw ValidationException::withMessages([
                    'event' => 'You have already applied to help organise this event.',
                ]);
            }

            $application = new EventApplication;
            $application->event_id = $lockedEvent->id;
            $application->user_id = $request->user()->id;
            $application->motivation = $validated['motivation'];
            $application->skills = $validated['skills'] ?? null;
            $application->save();
        });

        return redirect()->route('events.show', $event)
            ->with('success', 'Your application to help organise this event was submitted.');
    }
}
