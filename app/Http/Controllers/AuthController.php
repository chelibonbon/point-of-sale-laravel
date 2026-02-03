<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Setting;

class AuthController extends Controller
{
    public function index()
    {
        // Map to structure expected by view ($pengaturan->judul)
        $pengaturan = (object) [
            'judul' => config('app_settings.app_name', 'POS System'),
            'logo' => config('app_settings.app_logo', null),
        ];

        return view('auth.login', compact('pengaturan'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $request->email)->first();

        // Check if user exists and password matches MD5
        if ($user && md5($request->password) === $user->password) {
            Auth::login($user, $request->remember);
            $request->session()->regenerate();

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
