<?php
namespace App\Http\Controllers;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
class CountryController extends Controller {
 public function index(){return view('catalog.index',['items'=>Country::orderBy('name')->paginate(15),'type'=>'country']);}
 public function create(){return view('catalog.form',['item'=>new Country,'type'=>'country']);}
 public function store(Request $r){Country::create($r->validate(['name'=>'required|string|max:50',]));return redirect()->route('admin.countries.index')->with('success','Запись добавлена');}
 public function edit(Country $country){return view('catalog.form',['item'=>$country,'type'=>'country']);}
 public function update(Request $r,Country $country){$country->update($r->validate(['name'=>'required|string|max:50',]));return redirect()->route('admin.countries.index')->with('success','Запись изменена');}
 public function destroy(Country $country){try{$country->delete();}catch(QueryException $e){return back()->withErrors(['delete'=>'Нельзя удалить страну, связанную с фильмами.']);}return back()->with('success','Запись удалена');}
}