<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Item;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;

class ItemModerationController extends Controller
{
   public function index(): View {
    $items = Item::query()
        ->where('status', 'pending')
        ->with('user')
        ->oldest()
        ->paginate(10);

    return view('moderation.index', ['items'=>$items]);
   }

   public function photo(Item $item): StreamedResponse
{
    $disk = Storage::disk('local');

    abort_unless($disk->exists($item->photo_path), 404);

    return $disk->response($item->photo_path, null, [
        'Cache-Control' => 'private, no-store',
        'X-Content-Type-Options' => 'nosniff',
    ]);
}

    public function review(Request $request, Item $item): JsonResponse
    {
        $validated = $request-> validate([
            'status' => ['required', 'in:approved,rejected']
        ]);

        $updated = Item::query()
            ->whereKey($item->id)
            ->where('status', 'pending')
            ->update(['status' => $validated['status']]);
        abort_if($updated === 0, 409, 'This item has already been reviewed.');

        return response()->json([
            'message' => 'The review decision was saved.',
            'status' => $validated['status'],
        ]);
    }
}
