<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route($this->dashboardRoute(Auth::user()));
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('username', $credentials['username'])->first();

        if (! $user) {
            return $this->loginGagal($request, 'User tidak ditemukan');
        }

        if (! Hash::check($credentials['password'], $user->password)) {
            return $this->loginGagal($request, 'Password salah');
        }

        Auth::login($user);
        $request->session()->regenerate();

        $redirect = route($this->dashboardRoute($user));

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'role' => $user->role,
                'username' => $user->username,
                'redirect' => $redirect,
                'message' => 'Login Berhasil',
            ]);
        }

        return redirect($redirect);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }

    private function dashboardRoute(User $user): string
    {
        return $user->role === 'admin' ? 'admin.dashboard' : 'penghuni.dashboard';
    }

    private function loginGagal(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 422);
        }

        return back()
            ->withInput($request->only('username'))
            ->with('error', $message)
            ->with('open_login', true);
    }
}
