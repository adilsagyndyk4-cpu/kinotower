<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttachCategoryRequest;
use App\Models\Category;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryFilmController extends Controller
{
    public function index(Film $film): View
    {
        $film->load('categories');

        return view('films.categories', compact('film'));
    }

    public function create(Film $film): View
    {
        $categories = Category::whereDoesntHave('films', fn ($query) => $query->where('films.id', $film->id))->orderBy('name')->get();

        return view('films.category-form', compact('film', 'categories'));
    }

    public function store(AttachCategoryRequest $request, Film $film): RedirectResponse
    {
        $data = $request->validated();
        $film->categories()->syncWithoutDetaching([$data['category_id']]);

        return redirect()->route('admin.film-categories.index', $film)->with('success', 'Жанр добавлен');
    }

    public function destroy(Film $film, Category $category): RedirectResponse
    {
        $film->categories()->detach($category->id);

        return back()->with('success', 'Жанр удалён');
    }
}
