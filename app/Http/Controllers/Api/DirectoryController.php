<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use App\Models\Country;
use App\Models\Gender;
use Illuminate\Http\JsonResponse;

class DirectoryController
{
    public function categories(): JsonResponse
    {
        $categories = Category::with('parent')->withCount('films')->orderBy('id')->get()
            ->map(fn (Category $category) => [
                ...$category->only(['id', 'name']),
                'parentCategory' => $category->parent?->only(['id', 'name']),
                'filmCount' => $category->films_count,
            ]);

        return response()->json(['categories' => $categories]);
    }

    public function countries(): JsonResponse
    {
        $countries = Country::withCount('films')->orderBy('id')->get()
            ->map(fn (Country $country) => [
                ...$country->only(['id', 'name']),
                'filmCount' => $country->films_count,
            ]);

        return response()->json(['countries' => $countries]);
    }

    public function genders(): JsonResponse
    {
        return response()->json(['genders' => Gender::orderBy('id')->get(['id', 'name'])]);
    }
}
