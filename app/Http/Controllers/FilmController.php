<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilmRequest;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FilmController extends Controller
{
    public function index(Request $request): View
    {
        $films = Film::with(['country', 'categories'])
            ->when($request->filled('country'), fn ($query) => $query->where('country_id', $request->country))
            ->when($request->filled('category'), fn ($query) => $query->whereHas('categories', fn ($categories) => $categories->whereKey($request->input('category'))))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('films.index', [
            'films' => $films,
            'countries' => Country::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('films.form', ['film' => new Film, 'countries' => Country::orderBy('name')->get()]);
    }

    public function store(FilmRequest $request): RedirectResponse
    {
        $film = Film::create($request->validated());

        return redirect()->route('admin.films.show', $film)->with('success', 'Фильм добавлен');
    }

    public function show(Film $film): View
    {
        $film->load(['country', 'categories']);

        return view('films.show', compact('film'));
    }

    public function edit(Film $film): View
    {
        return view('films.form', compact('film') + ['countries' => Country::orderBy('name')->get()]);
    }

    public function update(FilmRequest $request, Film $film): RedirectResponse
    {
        $film->update($request->validated());

        return redirect()->route('admin.films.show', $film)->with('success', 'Фильм изменён');
    }

    public function destroy(Film $film): RedirectResponse
    {
        $film->delete();

        return redirect()->route('admin.films.index')->with('success', 'Фильм удалён');
    }
}
