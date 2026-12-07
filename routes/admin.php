<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,CountryController,CategoryController,FilmController,CategoryFilmController,UserController,ReviewFilmController,RatingFilmController};
Route::get('login',[AuthController::class,'index'])->name('login');
Route::post('login',[AuthController::class,'login'])->name('login.submit');
Route::middleware('auth:admin')->group(function(){
 Route::post('logout',[AuthController::class,'logout'])->name('logout');
 Route::get('/',fn()=>redirect()->route('admin.films.index'))->name('home');
 Route::resource('countries',CountryController::class)->except('show');
 Route::resource('categories',CategoryController::class)->except('show');
 Route::resource('films',FilmController::class);
 Route::resource('films.categories',CategoryFilmController::class)->only(['index','create','store','destroy'])->names('film-categories');
 Route::get('users',[UserController::class,'index'])->name('users.index');
 Route::delete('users/{user}',[UserController::class,'destroy'])->name('users.destroy');
 Route::patch('users/{id}/restore',[UserController::class,'restore'])->name('users.restore');
 Route::get('reviews',[ReviewFilmController::class,'index'])->name('reviews.index');
 Route::patch('reviews/{review}/approved',[ReviewFilmController::class,'approved'])->name('reviews.approved');
 Route::delete('reviews/{review}',[ReviewFilmController::class,'destroy'])->name('reviews.destroy');
 Route::get('ratings',[RatingFilmController::class,'index'])->name('ratings.index');
 Route::delete('ratings/{rating}',[RatingFilmController::class,'destroy'])->name('ratings.destroy');
});
