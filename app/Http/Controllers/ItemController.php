<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ItemController extends Controller
{  

    public function index(): View
    {
    $items = Item::query()
        ->where('status', 'approved')
        ->withExists([
            'bookings as is_reserved' => function (Builder $query): void {
                $query->current();
            },
            'bookings as is_collected' => function (Builder $query): void {
                $query->where('status', 'collected');
            },
        ])
        ->latest()
        ->paginate(10);

    return view('items.index', ['items' => $items]);
    }
    

    public function photo(Item $item): StreamedResponse
    {
    abort_unless($item->status === 'approved', 404);

    $disk = Storage::disk('local');

    abort_unless($disk->exists($item->photo_path), 404);

    return $disk->response($item->photo_path, null, [
        'Cache-Control' => 'private, no-store',
        'X-Content-Type-Options' => 'nosniff',
    ]);
    }


    public function create(): View {
    return view('items.create');
   }

   public function store(Request $request): RedirectResponse {

        
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

        ]);

        $photoPath = $request->file('photo')->store('items','local');
         abort_if($photoPath === false, 500, 'The photo could not be saved.');

        try {
        $item = new Item();

        $item->user_id = $request->user()->id;
        $item->title = $validated['title'];
        $item->description = $validated['description'];
        $item->photo_path = $photoPath;
        $item->status = 'pending';

        $item->save();
        } catch (Throwable $exception) {
        Storage::disk('local')->delete($photoPath);

        throw $exception;
    }

    return redirect()
        ->route('items.create')
        ->with('success', 'Your item was submitted for review.'); 


   }
}
