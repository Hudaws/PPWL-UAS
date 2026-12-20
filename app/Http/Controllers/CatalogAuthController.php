<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CatalogAuthController extends Controller
{
    /**
     * Display the Blade session login form for catalog administration.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('post.dashboard');
        }

        return view('catalog.auth.login');
    }

    /**
     * Authenticate an admin or lecturer using session-based authentication.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $user = Auth::user();
        if (! $user || ! in_array($user->user_role, [UserRole::Admin, UserRole::Lecturer], true) || $user->status !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Akun ini tidak memiliki hak akses admin katalog.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('post.dashboard'));
    }

    /**
     * Log out the authenticated admin session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('catalog.login')->with('success', 'Anda telah keluar dari panel admin.');
    }
}
