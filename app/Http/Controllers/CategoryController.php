<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
class CategoryController extends Controller {
 public function index(){return view('catalog.index',['items'=>Category::orderBy('name')->paginate(15),'type'=>'category']);}
 public function create(){return view('catalog.form',['item'=>new Category,'type'=>'category']);}
 public function store(Request $r){Category::create($r->validate(['name'=>'required|string|max:150','parent_id'=>'nullable|exists:categories,id',]));return redirect()->route('admin.categories.index')->with('success','Запись добавлена');}
 public function edit(Category $category){return view('catalog.form',['item'=>$category,'type'=>'category']);}
 public function update(Request $r,Category $category){$category->update($r->validate(['name'=>'required|string|max:150','parent_id'=>'nullable|exists:categories,id',]));return redirect()->route('admin.categories.index')->with('success','Запись изменена');}
 public function destroy(Category $category){try{$category->delete();}catch(QueryException $e){return back()->withErrors(['delete'=>'Нельзя удалить страну, связанную с фильмами.']);}return back()->with('success','Запись удалена');}
}