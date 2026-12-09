<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('catalog.index', ['items' => Category::orderBy('name')->paginate(15), 'type' => 'category']);
    }

    public function create(): View
    {
        return view('catalog.form', ['item' => new Category, 'type' => 'category']);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::create($request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Запись добавлена');
    }

    public function edit(Category $category): View
    {
        return view('catalog.form', ['item' => $category, 'type' => 'category']);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Запись изменена');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', 'Запись удалена');
    }
}
