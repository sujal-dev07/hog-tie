<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // ✅ add this

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        // ✅ STEP 1: validation add
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // ✅ STEP 2: user check manually (IMPORTANT FIX)
        $user = \App\Models\User::where('email', $request->email)->first();

        // ❌ user not found
        if (!$user) {
            return back()->withErrors(['email' => 'User not found']);
        }

        // ❌ password mismatch
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Invalid credentials']);
        }

        // ❌ not admin
        if ($user->role !== 'admin') {
            return back()->withErrors(['email' => 'Not an admin']);
        }

        // ✅ STEP 3: login
        Auth::login($user);

        return redirect()->route('admin.dashboard');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('admin.login');
    }
}