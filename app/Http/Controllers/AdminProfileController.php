<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminProfileController extends Controller
{
    /**
     * Tampilkan halaman profil dan keamanan pengelola GasVote.
     */
    public function show(): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->isAdmin()) {
            return redirect()->route('admin.login');
        }

        $initials = collect(explode(' ', trim($user->name)))
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => Str::upper(Str::substr($part, 0, 1)))
            ->implode('');

        $profileData = config('gasvote.admin_profile');
        $profileData['audit_signature'] = "Disetujui oleh {$user->name} — Tim Operasional GasVote Indonesia";
        $profileData['emergency_contact'] = $user->phone ?: $profileData['emergency_contact'];

        return view('admin.profile', array_merge(
            [
                'admin' => [
                    'name' => $user->name,
                    'first_name' => $user->firstName(),
                    'email' => $user->email,
                ],
                'initials' => $initials !== '' ? $initials : 'AD',
            ],
            $profileData,
        ));
    }

    /**
     * Perbarui data akun pengelola di database.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->isAdmin()) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? $user->phone,
        ]);

        return redirect()->route('admin.profile')
            ->with('admin_profile_status', 'Data akun pengelola berhasil disimpan.');
    }

    /**
     * Perbarui kata sandi ruang admin di database.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->isAdmin()) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8'],
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            return redirect()->route('admin.profile')
                ->withErrors(['current_password' => 'Kata sandi saat ini tidak cocok.']);
        }

        $user->update(['password' => $validated['new_password']]);

        return redirect()->route('admin.profile')
            ->with('admin_profile_status', 'Kata sandi ruang admin berhasil diperbarui.');
    }
}
