<?php
namespace App\Http\Controllers;
use App\Models\{Film,Category};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class CategoryFilmController extends Controller {
 public function index(Film $film){$film->load('categories');return view('films.categories',compact('film'));}
 public function create(Film $film){$categories=Category::whereDoesntHave('films',fn($q)=>$q->where('films.id',$film->id))->orderBy('name')->get();return view('films.category-form',compact('film','categories'));}
 public function store(Request $r,Film $film){$data=$r->validate(['category_id'=>['required',Rule::exists('categories','id')->whereNull('deleted_at')]]);$film->categories()->syncWithoutDetaching([$data['category_id']]);return redirect()->route('admin.film-categories.index',$film)->with('success','Жанр добавлен');}
 public function destroy(Film $film,Category $category){$film->categories()->detach($category->id);return back()->with('success','Жанр удалён');}
}