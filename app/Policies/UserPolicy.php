<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Menentukan apakah pengguna dapat melihat daftar seluruh user (Khusus Admin).
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Menentukan apakah pengguna dapat melihat profil akun tertentu.
     */
    public function view(User $user, User $model): bool
    {
        return $user->isAdmin() || $user->id === $model->id;
    }

    /**
     * Menentukan apakah pengguna dapat membuat user baru (Khusus Admin).
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Menentukan apakah pengguna dapat memperbarui data user.
     */
    public function update(User $user, User $model): bool
    {
        return $user->isAdmin() || $user->id === $model->id;
    }

    /**
     * Menentukan apakah pengguna dapat menghapus user (Khusus Admin, dilarang menghapus akun sendiri).
     */
    public function delete(User $user, User $model): bool
    {
        return $user->isAdmin() && $user->id !== $model->id;
    }
}
