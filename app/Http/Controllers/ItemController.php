<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ItemController extends Controller
{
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
