<?php
namespace App\Http\Controllers;
use App\Models\{Rating,Film};
use Illuminate\Http\Request;
class RatingFilmController extends Controller {public function index(Request $r){$ratings=Rating::with(['film','user'])->when($r->filled('film'),fn($q)=>$q->where('film_id',$r->film))->latest()->paginate(15)->withQueryString();return view('moderation.ratings',compact('ratings')+['films'=>Film::orderBy('name')->get()]);} public function destroy(Rating $rating){$rating->delete();return back()->with('success','Оценка удалена');}}
