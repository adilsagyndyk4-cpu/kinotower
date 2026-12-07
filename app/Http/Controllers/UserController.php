<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
class UserController extends Controller {public function index(Request $r){$users=User::withTrashed()->with('gender')->when($r->get('status')==='deleted',fn($q)=>$q->onlyTrashed())->latest()->paginate(15)->withQueryString();return view('users.index',compact('users'));} public function destroy(User $user){$user->delete();return back()->with('success','Пользователь удалён');} public function restore($id){User::onlyTrashed()->findOrFail($id)->restore();return back()->with('success','Пользователь восстановлен');}}
