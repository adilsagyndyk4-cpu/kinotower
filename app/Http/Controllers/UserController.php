<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::withTrashed()->with('gender')
            ->when($request->get('status') === 'deleted', fn ($query) => $query->onlyTrashed())
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return back()->with('success', 'Пользователь удалён');
    }

    public function restore($id): RedirectResponse
    {
        User::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Пользователь восстановлен');
    }
}
