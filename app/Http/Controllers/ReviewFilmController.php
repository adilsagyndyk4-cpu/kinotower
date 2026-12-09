<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewFilmController extends Controller
{
    public function index(Request $request): View
    {
        $reviews = Review::with(['film', 'user'])
            ->when($request->filled('film'), fn ($query) => $query->where('film_id', $request->film))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('moderation.reviews', compact('reviews') + ['films' => Film::orderBy('name')->get()]);
    }

    public function approved(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => true]);

        return back()->with('success', 'Отзыв одобрен');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Отзыв удалён');
    }
}
