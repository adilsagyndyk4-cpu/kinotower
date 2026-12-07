<?php
namespace App\Http\Controllers;
use App\Models\{Review,Film};
use Illuminate\Http\Request;
class ReviewFilmController extends Controller {public function index(Request $r){$reviews=Review::with(['film','user'])->when($r->filled('film'),fn($q)=>$q->where('film_id',$r->film))->latest()->paginate(15)->withQueryString();return view('moderation.reviews',compact('reviews')+['films'=>Film::orderBy('name')->get()]);} public function approved(Review $review){$review->update(['is_approved'=>true]);return back()->with('success','Отзыв одобрен');} public function destroy(Review $review){$review->delete();return back()->with('success','Отзыв удалён');}}
