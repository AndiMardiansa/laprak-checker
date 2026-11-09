<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\UpdatePasswordRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil pengguna dan ubah password.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Perbarui informasi profil (nama dan email).
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        ActivityLog::record(
            $user->id,
            'PROFILE_UPDATE',
            "Pengguna {$user->name} memperbarui informasi akun."
        );

        return redirect()->route('profile.edit')
            ->with('status', 'Informasi profil berhasil diperbarui.');
    }

    /**
     * Perbarui kata sandi pengguna.
     */
    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->update([
            'password' => Hash::make($request->validated('password')),
        ]);

        ActivityLog::record(
            $user->id,
            'PASSWORD_UPDATE',
            "Pengguna {$user->name} berhasil mengubah kata sandi."
        );

        return redirect()->route('profile.edit')
            ->with('status', 'Kata sandi berhasil diperbarui.');
    }
}
