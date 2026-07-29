<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login', [
            'mode' => 'customer',
            'googleConfigured' => filled(config('services.google.client_id'))
                && filled(config('services.google.client_secret')),
            'loginImage' => config('assets.images.login'),
        ]);
    }

    public function adminLogin()
    {
        return view('auth.login', [
            'mode' => 'admin',
            'googleConfigured' => filled(config('services.google.client_id'))
                && filled(config('services.google.client_secret')),
            'loginImage' => config('assets.images.login'),
        ]);
    }

    public function register()
    {
        return view('auth.register', [
            'loginImage' => config('assets.images.login'),
        ]);
    }

    public function storeRegistration(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => 'customer',
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $request->session()->forget('url.intended');

        return redirect()->route('customer.home')->with('status', 'Registrasi berhasil.');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:160'],
            'password' => ['required', 'string'],
        ]);

        $email = Str::lower($validated['email']);
        $user = User::query()->where('email', $email)->first();

        if ($user?->role === 'admin') {
            return back()
                ->withErrors('Email ini adalah akun admin. Silakan masuk melalui halaman admin.')
                ->onlyInput('email');
        }

        if (! $user || $user->role !== 'customer' || ! Hash::check($validated['password'], (string) $user->password)) {
            return back()
                ->withErrors('Email atau password customer tidak sesuai.')
                ->onlyInput('email');
        }

        Auth::login($user, remember: $request->boolean('remember'));
        $request->session()->regenerate();

        $request->session()->forget('url.intended');

        return redirect()->route('customer.home')->with('status', 'Berhasil masuk sebagai customer.');
    }

    public function adminAuthenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['email'] = Str::lower($credentials['email']);

        if (! Auth::attempt($credentials + ['role' => 'admin'], $request->boolean('remember'))) {
            return back()
                ->withErrors('Email atau password admin tidak sesuai.')
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $request->session()->forget('url.intended');

        return redirect()->route('admin.dashboard')->with('status', 'Berhasil login sebagai admin.');
    }

    public function redirectToGoogle(): RedirectResponse
    {
        if (! config('services.google.client_id') || ! config('services.google.client_secret')) {
            return back()->withErrors('Google Client ID dan Client Secret belum dikonfigurasi.');
        }

        request()->session()->forget('url.intended');
        request()->session()->put('auth_intended_role', request()->routeIs('admin.*') ? 'admin' : 'customer');

        return Socialite::driver('google')
            ->redirectUrl(config('services.google.redirect') ?: route('auth.google.callback'))
            ->redirect();
    }

    public function handleGoogleCallback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')
                ->redirectUrl(config('services.google.redirect') ?: route('auth.google.callback'))
                ->user();
        } catch (Throwable) {
            return redirect()->route($this->failedOAuthRoute())->withErrors('Login Google gagal. Silakan coba lagi.');
        }

        if (! $googleUser->getEmail()) {
            return redirect()->route($this->failedOAuthRoute())->withErrors('Akun Google tidak mengirimkan alamat email.');
        }

        $email = Str::lower($googleUser->getEmail());
        $intendedRole = session()->pull('auth_intended_role', 'customer');
        $existing = User::query()->where('email', $email)->first();

        if ($intendedRole === 'admin' && ! $this->isAllowedAdminEmail($email, $existing)) {
            return redirect()->route('admin.login')
                ->withErrors('Email Google ini tidak terdaftar sebagai admin.');
        }

        if ($intendedRole === 'customer' && $existing?->role === 'admin') {
            return redirect()->route('admin.login')
                ->withErrors('Email Google ini adalah akun admin. Silakan masuk melalui halaman admin.');
        }

        $role = $intendedRole === 'admin' ? 'admin' : 'customer';

        $user = User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $googleUser->getName() ?: $googleUser->getNickname() ?: $googleUser->getEmail(),
                'role' => $role,
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => now(),
            ],
        );

        Auth::login($user, remember: true);
        request()->session()->regenerate();
        request()->session()->forget('url.intended');

        return redirect($this->homeRoute())->with('status', 'Berhasil login dengan Google.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda sudah logout.');
    }

    private function homeRoute(): string
    {
        return auth()->user()?->role === 'admin'
            ? route('admin.dashboard')
            : route('customer.home');
    }

    private function failedOAuthRoute(): string
    {
        return session('auth_intended_role') === 'admin' ? 'admin.login' : 'login';
    }

    private function isAllowedAdminEmail(string $email, ?User $existing): bool
    {
        if ($existing?->role === 'admin') {
            return true;
        }

        $emails = collect([
            env('ADMIN_EMAIL', 'admin@inventory.local'),
            ...explode(',', (string) env('ADMIN_OAUTH_EMAILS', '')),
        ])
            ->map(fn (string $value) => Str::lower(trim($value)))
            ->filter()
            ->all();

        return in_array($email, $emails, true);
    }
}
