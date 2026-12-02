<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\Auth\AdminLoginRequest;
use App\Http\Requests\Auth\RegisterUserRequest;
use App\Http\Requests\Auth\UserLoginRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthPageController extends Controller
{
    /**
     * Halaman masuk untuk pengguna (tab Login aktif).
     */
    public function userLogin(): View
    {
        return view('auth.user', ['initialTab' => 'login']);
    }

    /**
     * Autentikasi pengguna menggunakan email atau username.
     */
    public function authenticateUser(UserLoginRequest $request): RedirectResponse
    {
        $login = $request->string('login')->trim()->toString();
        $password = $request->string('login_password')->toString();

        $user = User::query()
            ->where('email', $login)
            ->orWhere('username', $login)
            ->first();

        if ($user === null || ! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'login' => 'Email/username atau kata sandi salah.',
            ]);
        }

        if ($user->isAdmin()) {
            throw ValidationException::withMessages([
                'login' => 'Akun ini adalah administrator. Silakan masuk melalui halaman admin.',
            ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Halaman pendaftaran (tab Register aktif).
     */
    public function register(): View
    {
        return view('auth.user', ['initialTab' => 'register']);
    }

    /**
     * Daftarkan akun pengguna baru dan langsung masuk ke dashboard.
     */
    public function storeUser(RegisterUserRequest $request): RedirectResponse
    {
        $email = $request->string('register_email')->trim()->lower()->toString();
        $username = $this->generateUniqueUsername($email);

        $user = User::query()->create([
            'name' => $request->string('register_name')->trim()->toString(),
            'username' => $username,
            'email' => $email,
            'role' => UserRole::User,
            'vote_balance' => 5,
            'phone' => $this->generateUniqueTelkomselPhone(),
            'email_verified_at' => now(),
            'password' => $request->string('register_password')->toString(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Halaman masuk untuk admin.
     */
    public function adminLogin(): View
    {
        return view('auth.admin');
    }

    /**
     * Autentikasi administrator GasVote.
     */
    public function authenticateAdmin(AdminLoginRequest $request): RedirectResponse
    {
        $email = $request->string('admin_email')->trim()->toString();
        $password = $request->string('admin_password')->toString();

        $user = User::query()->where('email', $email)->first();

        if ($user === null || ! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'admin_email' => 'Email atau kata sandi admin salah.',
            ]);
        }

        if (! $user->isAdmin()) {
            throw ValidationException::withMessages([
                'admin_email' => 'Akun ini bukan administrator GasVote.',
            ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * Keluar dari sesi pengguna atau administrator.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Halaman lupa kata sandi.
     */
    public function forgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Buat username unik dari potongan awal email.
     */
    private function generateUniqueUsername(string $email): string
    {
        $base = Str::slug(Str::before($email, '@'), '');

        if ($base === '') {
            $base = 'user';
        }

        $candidate = $base;
        $attempt = 1;

        while (User::query()->where('username', $candidate)->exists()) {
            $candidate = $base.$attempt;
            $attempt++;
        }

        return $candidate;
    }

    /**
     * Buat nomor Telkomsel unik untuk setiap pengguna yang baru mendaftar.
     */
    private function generateUniqueTelkomselPhone(): string
    {
        $prefixes = ['0811', '0812', '0813', '0821', '0822', '0852'];

        do {
            $prefix = $prefixes[array_rand($prefixes)];
            $middle = str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
            $last = str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
            $phone = "{$prefix} {$middle} {$last}";
        } while (User::query()->where('phone', $phone)->exists());

        return $phone;
    }
}
