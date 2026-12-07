<?php
namespace App\Http\Controllers;
use App\Models\{Film,Country,Category};
use Illuminate\Http\Request;
class FilmController extends Controller {
 public function index(Request $r){$films=Film::with(['country','categories'])->when($r->filled('country'),fn($q)=>$q->where('country_id',$r->country))->when($r->filled('category'),fn($q)=>$q->whereHas('categories',fn($q)=>$q->where('categories.id',$r->category)))->latest()->paginate(10)->withQueryString();return view('films.index',compact('films')+['countries'=>Country::orderBy('name')->get(),'categories'=>Category::orderBy('name')->get()]);}
 public function create(){return view('films.form',['film'=>new Film,'countries'=>Country::orderBy('name')->get()]);}
 private function data(Request $r){return $r->validate(['name'=>'required|string|max:150','country_id'=>'required|exists:countries,id','duration'=>'required|integer|min:1|max:65535','year_of_issue'=>'required|integer|between:1901,2155','age'=>'required|integer|between:0,255','link_img'=>'nullable|url|max:255','link_kinopoisk'=>'nullable|url|max:255','link_video'=>'required|url|max:255']);}
 public function store(Request $r){$film=Film::create($this->data($r));return redirect()->route('admin.films.show',$film)->with('success','Фильм добавлен');}
 public function show(Film $film){$film->load(['country','categories']);return view('films.show',compact('film'));}
 public function edit(Film $film){return view('films.form',compact('film')+['countries'=>Country::orderBy('name')->get()]);}
 public function update(Request $r,Film $film){$film->update($this->data($r));return redirect()->route('admin.films.show',$film)->with('success','Фильм изменён');}
 public function destroy(Film $film){$film->delete();return redirect()->route('admin.films.index')->with('success','Фильм удалён');}
}