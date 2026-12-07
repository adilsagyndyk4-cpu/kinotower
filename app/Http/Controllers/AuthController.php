<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
class AuthController extends Controller {
 public function index(){return view('auth.login');}
 public function login(Request $r){$data=$r->validate(['email'=>'required|email','password'=>'required|string']);$key=Str::lower($data['email']).'|'.$r->ip(); if(RateLimiter::tooManyAttempts($key,5)) return back()->withErrors(['email'=>'Слишком много попыток. Попробуйте позже.'])->onlyInput('email'); if(Auth::guard('admin')->attempt($data,$r->boolean('remember'))){RateLimiter::clear($key);$r->session()->regenerate();return redirect()->intended(route('admin.home'));} RateLimiter::hit($key,60);return back()->withErrors(['email'=>'Неверный email или пароль.'])->onlyInput('email');}
 public function logout(Request $r){Auth::guard('admin')->logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('admin.login');}
}