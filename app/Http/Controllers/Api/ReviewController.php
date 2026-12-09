<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\StoreReviewRequest;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ReviewController
{
    public function index(User $user): JsonResponse
    {
        $reviews = $user->reviews()->with('film')->latest()->orderByDesc('id')->get();

        return response()->json(['reviews' => $reviews->map($this->reviewData(...))]);
    }

    public function store(StoreReviewRequest $request, User $user): JsonResponse
    {
        $review = $user->reviews()->create($request->validated() + ['is_approved' => false]);

        return response()->json($this->reviewData($review->load('film')), 201);
    }

    public function destroy(Request $request, User $user, string $id): Response
    {
        abort_unless($request->user()->is($user), 403);
        $review = $user->reviews()->find($id);
        abort_unless($review, 404, 'Review not found');
        $review->delete();

        return response()->noContent();
    }

    private function reviewData(Review $review): array
    {
        return [
            'id' => $review->id,
            'film' => $review->film->only(['id', 'name']),
            'message' => $review->message,
            'is_approved' => (int) $review->is_approved,
            'created_at' => $review->created_at?->toISOString(),
        ];
    }
}
