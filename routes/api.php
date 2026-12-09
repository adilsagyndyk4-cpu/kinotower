<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    Route::get('films', [\App\Http\Controllers\Api\FilmController::class, 'index']);
    Route::prefix('films/{film}')->whereNumber('film')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\FilmController::class, 'show'])->missing(fn () => response()->json(['message' => 'Film not found'], 404));
        Route::get('reviews', [\App\Http\Controllers\Api\FilmController::class, 'reviews'])->missing(fn () => response()->json(['message' => 'Film not found'], 404));
    });
    Route::get('categories', [\App\Http\Controllers\Api\DirectoryController::class, 'categories']);
    Route::get('countries', [\App\Http\Controllers\Api\DirectoryController::class, 'countries']);
    Route::get('genders', [\App\Http\Controllers\Api\DirectoryController::class, 'genders']);

    Route::post('auth/signup', [\App\Http\Controllers\Api\AuthController::class, 'signup'])->middleware('throttle:10,1');
    Route::post('auth/signin', [\App\Http\Controllers\Api\AuthController::class, 'signin'])->middleware('throttle:10,1');

    Route::middleware(['auth:sanctum', \App\Http\Middleware\RequireApiToken::class])->group(function () {
        Route::post('auth/signout', [\App\Http\Controllers\Api\AuthController::class, 'signout']);
        Route::put('users', [\App\Http\Controllers\Api\UserController::class, 'update']);
        Route::delete('users', [\App\Http\Controllers\Api\UserController::class, 'destroy']);

        Route::prefix('users/{user}')->whereNumber('user')->group(function () {
            $missing = fn () => response()->json(['message' => 'User not found'], 404);
            Route::get('/', [\App\Http\Controllers\Api\UserController::class, 'show'])->missing($missing);
            Route::get('reviews', [\App\Http\Controllers\Api\ReviewController::class, 'index'])->missing($missing);
            Route::post('reviews', [\App\Http\Controllers\Api\ReviewController::class, 'store'])->missing($missing);
            Route::delete('reviews/{id}', [\App\Http\Controllers\Api\ReviewController::class, 'destroy'])->whereNumber('id')->missing($missing);

            Route::get('ratings', [\App\Http\Controllers\Api\RatingController::class, 'index'])->missing($missing);
            Route::post('ratings', [\App\Http\Controllers\Api\RatingController::class, 'store'])->missing($missing);
            Route::delete('ratings/{id}', [\App\Http\Controllers\Api\RatingController::class, 'destroy'])->whereNumber('id')->missing($missing);
        });
    });
});
