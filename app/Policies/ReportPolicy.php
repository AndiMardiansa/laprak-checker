<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\User;

class ReportPolicy
{
    /**
     * Menentukan apakah pengguna dapat melihat daftar laporan.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Menentukan apakah pengguna dapat melihat detail laporan tertentu.
     */
    public function view(User $user, Report $report): bool
    {
        return $user->isAdmin() || $report->user_id === $user->id;
    }

    /**
     * Menentukan apakah pengguna dapat mengunggah laporan baru.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Menentukan apakah pengguna dapat memperbarui laporan.
     */
    public function update(User $user, Report $report): bool
    {
        return $user->isAdmin() || $report->user_id === $user->id;
    }

    /**
     * Menentukan apakah pengguna dapat menghapus laporan (Khusus Admin).
     */
    public function delete(User $user, Report $report): bool
    {
        return $user->isAdmin();
    }

    /**
     * Menentukan apakah pengguna dapat mengunduh dokumen laporan/PDF hasil evaluasi.
     */
    public function download(User $user, Report $report): bool
    {
        return $user->isAdmin() || $report->user_id === $user->id;
    }
}
