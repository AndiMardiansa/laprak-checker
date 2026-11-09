<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Tampilkan daftar seluruh pengguna sistem dengan pencarian dan filter peran.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $query = User::query()->withCount('reports');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        $roles = [
            User::ROLE_ADMIN => 'Administrator',
            User::ROLE_DOSEN => 'Dosen Pengampu',
            User::ROLE_ASISTEN => 'Asisten Praktikum',
        ];

        return view('users.index', compact('users', 'roles'));
    }

    /**
     * Tampilkan formulir pendaftaran pengguna baru.
     */
    public function create(): View
    {
        Gate::authorize('create', User::class);

        $roles = [
            User::ROLE_ADMIN => 'Administrator',
            User::ROLE_DOSEN => 'Dosen Pengampu',
            User::ROLE_ASISTEN => 'Asisten Praktikum',
        ];

        return view('users.create', compact('roles'));
    }

    /**
     * Simpan data pengguna baru ke database.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        ActivityLog::record(
            auth()->id(),
            'user_created',
            "Menambahkan pengguna baru: {$user->name} ({$user->email}) dengan peran {$user->role_label}"
        );

        return redirect()->route('users.index')
            ->with('success', "Pengguna {$user->name} berhasil ditambahkan.");
    }

    /**
     * Tampilkan formulir edit data pengguna.
     */
    public function edit(User $user): View
    {
        Gate::authorize('update', $user);

        $roles = [
            User::ROLE_ADMIN => 'Administrator',
            User::ROLE_DOSEN => 'Dosen Pengampu',
            User::ROLE_ASISTEN => 'Asisten Praktikum',
        ];

        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Perbarui data pengguna di database.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        ActivityLog::record(
            auth()->id(),
            'user_updated',
            "Memperbarui profil pengguna: {$user->name} ({$user->email})"
        );

        return redirect()->route('users.index')
            ->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    /**
     * Hapus akun pengguna dari sistem.
     */
    public function destroy(User $user): RedirectResponse
    {
        if (auth()->id() === $user->id) {
            return redirect()->route('users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        Gate::authorize('delete', $user);

        $userName = $user->name;
        $userEmail = $user->email;

        $user->delete();

        ActivityLog::record(
            auth()->id(),
            'user_deleted',
            "Menghapus pengguna: {$userName} ({$userEmail})"
        );

        return redirect()->route('users.index')
            ->with('success', "Pengguna {$userName} berhasil dihapus dari sistem.");
    }
}
