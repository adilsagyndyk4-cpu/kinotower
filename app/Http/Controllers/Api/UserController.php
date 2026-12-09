<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\ProfileRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class UserController
{
    public function show(User $user): JsonResponse
    {
        $user->load('gender')->loadCount(['reviews', 'ratings']);

        return response()->json([
            ...$user->only(['id', 'fio', 'email']),
            'birthday' => $user->birthday?->toDateString(),
            'gender' => $user->gender->only(['id', 'name']),
            'reviewCount' => $user->reviews_count,
            'ratingCount' => $user->ratings_count,
        ]);
    }

    public function update(ProfileRequest $request): JsonResponse
    {
        $request->user()->update($request->validated());

        return response()->json(['status' => 'success']);
    }

    public function destroy(Request $request): Response
    {
        DB::transaction(function () use ($request) {
            $request->user()->tokens()->delete();
            $request->user()->delete();
        });

        return response()->noContent();
    }
}
