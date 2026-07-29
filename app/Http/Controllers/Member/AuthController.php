<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->role !== 'admin') {
            return redirect()->route('home');
        }

        return view('member.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::firstWhere('email', $credentials['email']);

        if (! $user) {
            $user = User::create([
                'name' => explode('@', $credentials['email'])[0] ?: 'Member Baru',
                'email' => $credentials['email'],
                'password' => $credentials['password'],
                'role' => 'user',
            ]);
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau kata sandi tidak cocok dengan akun kami.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('home');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $socialUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $exception) {
            return redirect()->route('login')->withErrors([
                'email' => 'Login Google gagal. Silakan coba lagi.',
            ]);
        }

        if (! $socialUser->getEmail()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Google tidak mengembalikan alamat email.',
            ]);
        }

        $user = User::firstWhere('email', $socialUser->getEmail());

        if (! $user) {
            $user = User::create([
                'name' => $socialUser->getName() ?: $socialUser->getNickname() ?: 'Pengguna Google',
                'email' => $socialUser->getEmail(),
                'provider' => 'google',
                'provider_id' => $socialUser->getId(),
                'password' => bin2hex(random_bytes(16)),
                'role' => 'user',
            ]);
        } elseif (! $user->provider || ! $user->provider_id) {
            $user->update([
                'provider' => 'google',
                'provider_id' => $socialUser->getId(),
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('member.login');
    }

    public function dashboard()
    {
        $user = Auth::user();
        if ($user && $user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $transactions = Transaction::with('event')
            ->where('customer_email', $user->email)
            ->latest()
            ->get();

        return view('member.dashboard', compact('transactions'));
    }
}
