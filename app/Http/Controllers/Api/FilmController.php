<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\FilmIndexRequest;
use App\Http\Resources\Api\FilmResource;
use App\Models\Film;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;

class FilmController
{
    public function index(FilmIndexRequest $request): JsonResponse
    {
        $query = $this->catalog();
        $sort = match ($request->validated('sortBy', 'name')) {
            'year' => 'year_of_issue',
            'rating' => 'ratings_avg_ball',
            default => 'name',
        };

        if ($country = (int) $request->validated('country', 0)) {
            $query->where('country_id', $country);
        }

        if ($category = (int) $request->validated('category', 0)) {
            $query->whereHas('categories', fn (Builder $genres) => $genres->whereKey($category));
        }

        if (($search = $request->validated('search')) !== null) {
            $pattern = '%'.strtr(mb_strtolower($search), ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
            $query->whereRaw("LOWER(name) LIKE ? ESCAPE '!'", [$pattern]);
        }

        $films = $query->orderBy($sort, $request->validated('sortDir', 'asc'))
            ->orderBy('films.id')
            ->paginate((int) $request->validated('size', 10), page: (int) $request->validated('page', 1));

        return response()->json([
            'page' => $films->currentPage(),
            'size' => $films->count(),
            'total' => $films->total(),
            'films' => FilmResource::collection($films->items()),
        ]);
    }

    public function show(Film $film): JsonResponse
    {
        $film = $this->catalog()->findOrFail($film->id);

        return response()->json(new FilmResource($film));
    }

    public function reviews(Film $film): JsonResponse
    {
        $reviews = $film->reviews()->where('is_approved', true)->with('user')
            ->latest()->orderByDesc('id')->get()
            ->map(fn ($review) => [
                'id' => $review->id,
                'user' => $review->user->only(['id', 'fio']),
                'message' => $review->message,
                'created_at' => $review->created_at?->toISOString(),
            ]);

        return response()->json(['reviews' => $reviews]);
    }

    private function catalog(): Builder
    {
        return Film::with(['country', 'categories' => fn ($query) => $query->orderBy('categories.id')])
            ->withAvg('ratings', 'ball')
            ->withCount('reviews');
    }
}
