<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\StoreRatingRequest;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class RatingController
{
    public function index(User $user): JsonResponse
    {
        $ratings = $user->ratings()->with('film')->latest()->orderByDesc('id')->get();

        return response()->json(['ratings' => $ratings->map($this->ratingData(...))]);
    }

    public function store(StoreRatingRequest $request, User $user): JsonResponse
    {
        return DB::transaction(function () use ($request, $user) {
            // Serialize rating creation for this user on MySQL, including the first rating.
            $owner = User::lockForUpdate()->findOrFail($user->id);
            if ($owner->ratings()->where('film_id', $request->validated('film_id'))->exists()) {
                return response()->json(['status' => 'invalid', 'message' => 'Score exist'], 401);
            }

            $rating = $owner->ratings()->create($request->validated());

            return response()->json($this->ratingData($rating->load('film')), 201);
        }, 3);
    }

    public function destroy(Request $request, User $user, string $id): Response
    {
        abort_unless($request->user()->is($user), 403);
        $rating = $user->ratings()->find($id);
        abort_unless($rating, 404, 'Rating not found');
        $rating->delete();

        return response()->noContent();
    }

    private function ratingData(Rating $rating): array
    {
        return [
            'id' => $rating->id,
            'film' => $rating->film->only(['id', 'name']),
            'score' => (int) $rating->ball,
            'created_at' => $rating->created_at?->toISOString(),
        ];
    }
}
