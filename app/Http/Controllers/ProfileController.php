<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\User;
use App\Models\VoteTransaction;
use App\Support\GasVoteData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil dan pengaturan akun pengguna GasVote.
     */
    public function show(): View
    {
        $userData = GasVoteData::resolveUserData();
        $profileData = config('gasvote.profile');
        $user = Auth::user();

        if ($user instanceof User && ! $user->isAdmin()) {
            if ($user->exists) {
                $profileData['account_id'] = 'USR-2026-'.str_pad((string) $user->id, 4, '0', STR_PAD_LEFT);
            }
            $profileData['username'] = '@'.ltrim($user->username, '@');
            $profileData['city'] = $user->city ?: $profileData['city'];
            $profileData['saved_phone']['number'] = $user->phone ?: $profileData['saved_phone']['number'];

            if (is_array($user->notification_preferences)) {
                $profileData['notifications'] = collect($profileData['notifications'])
                    ->map(fn (array $item): array => array_merge($item, [
                        'enabled' => (bool) ($user->notification_preferences[$item['key']] ?? $item['enabled']),
                    ]))
                    ->all();
            }

            if (GasVoteData::hasTable('purchases')) {
                $totalGb = Purchase::query()
                    ->with('dataPackage')
                    ->where('user_id', $user->id)
                    ->where('status', 'lunas')
                    ->get()
                    ->sum(fn (Purchase $p): int => ($p->dataPackage?->gb ?? 0) * $p->quantity);

                $profileData['quota_purchased'] = "{$totalGb} GB";
            }

            if (GasVoteData::hasTable('vote_transactions')) {
                $profileData['votes_sent'] = (int) VoteTransaction::query()
                    ->where('user_id', $user->id)
                    ->sum('votes');
            }
        }

        $initials = collect(explode(' ', trim($userData['name'])))
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => Str::upper(Str::substr($part, 0, 1)))
            ->implode('');

        return view('profile.index', array_merge(
            [
                'user' => $userData,
                'initials' => $initials !== '' ? $initials : 'GV',
            ],
            $profileData,
        ));
    }

    /**
     * Perbarui data profil pengguna di database.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (! $user instanceof User || $user->isAdmin()) {
            return redirect()->route('login')->with('status', 'Silakan masuk terlebih dahulu untuk menyimpan perubahan profil.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user->id)],
            'city' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'username' => ltrim($validated['username'], '@'),
            'email' => $validated['email'],
            'city' => $validated['city'] ?? $user->city,
            'phone' => $validated['phone'] ?? $user->phone,
        ]);

        return redirect()->route('profile.index')->with('profile_status', 'Informasi pribadi berhasil disimpan.');
    }

    /**
     * Perbarui kata sandi pengguna di database.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (! $user instanceof User || $user->isAdmin()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8'],
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            return redirect()->route('profile.index')
                ->withErrors(['current_password' => 'Kata sandi saat ini tidak cocok.']);
        }

        $user->update(['password' => $validated['new_password']]);

        return redirect()->route('profile.index')->with('profile_status', 'Kata sandi akun berhasil diperbarui.');
    }
}
