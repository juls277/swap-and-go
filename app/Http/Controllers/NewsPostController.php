<?php

namespace App\Http\Controllers;

use App\Models\NewsPost;
use Illuminate\View\View;

class NewsPostController extends Controller
{
    public function show(NewsPost $newsPost): View
    {
        abort_unless($newsPost->published_at !== null && $newsPost->published_at->lte(now()), 404);

        return view('news.show', [
            'newsPost' => $newsPost,
            'timezone' => config('calendar.timezone'),
        ]);
    }
}
