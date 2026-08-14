<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedAdminController extends Controller
{
    public function create()
    {
        return view('admin.pages.auth.login');
    }

    public function store(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (! Auth::attempt($credentials)) {
            return redirect()->back()->withErrors(['email' => 'Invalid credentials.']);
        }

        if (Auth::user()->role !== 'admin') {
            return redirect()->back()->withErrors(['email' => 'You are not authorized to access this resource.']);
        }

        $request->session()->regenerate();

        return redirect()->intended('admin.dashboard');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
