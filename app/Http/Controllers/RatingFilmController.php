<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Rating;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RatingFilmController extends Controller
{
    public function index(Request $request): View
    {
        $ratings = Rating::with(['film', 'user'])
            ->when($request->filled('film'), fn ($query) => $query->where('film_id', $request->film))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('moderation.ratings', compact('ratings') + ['films' => Film::orderBy('name')->get()]);
    }

    public function destroy(Rating $rating): RedirectResponse
    {
        $rating->delete();

        return back()->with('success', 'Оценка удалена');
    }
}
