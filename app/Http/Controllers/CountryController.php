<?php

namespace App\Http\Controllers;

use App\Http\Requests\CountryRequest;
use App\Models\Country;
use Illuminate\Database\ForeignKeyConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CountryController extends Controller
{
    public function index(): View
    {
        return view('catalog.index', ['items' => Country::orderBy('name')->paginate(15), 'type' => 'country']);
    }

    public function create(): View
    {
        return view('catalog.form', ['item' => new Country, 'type' => 'country']);
    }

    public function store(CountryRequest $request): RedirectResponse
    {
        Country::create($request->validated());

        return redirect()->route('admin.countries.index')->with('success', 'Запись добавлена');
    }

    public function edit(Country $country): View
    {
        return view('catalog.form', ['item' => $country, 'type' => 'country']);
    }

    public function update(CountryRequest $request, Country $country): RedirectResponse
    {
        $country->update($request->validated());

        return redirect()->route('admin.countries.index')->with('success', 'Запись изменена');
    }

    public function destroy(Country $country): RedirectResponse
    {
        try {
            $country->delete();
        } catch (ForeignKeyConstraintViolationException) {
            return back()->withErrors(['delete' => 'Нельзя удалить страну, связанную с фильмами.']);
        }

        return back()->with('success', 'Запись удалена');
    }
}
