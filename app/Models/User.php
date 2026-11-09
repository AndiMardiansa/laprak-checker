<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Role constants
     */
    public const ROLE_ADMIN = 'admin';
    public const ROLE_DOSEN = 'dosen';
    public const ROLE_ASISTEN = 'asisten';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi ke laporan praktikum yang diunggah pengguna.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Relasi ke log aktivitas pengguna.
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Memeriksa apakah pengguna memiliki role Admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Memeriksa apakah pengguna memiliki role Dosen.
     */
    public function isDosen(): bool
    {
        return $this->role === self::ROLE_DOSEN;
    }

    /**
     * Memeriksa apakah pengguna memiliki role Asisten.
     */
    public function isAsisten(): bool
    {
        return $this->role === self::ROLE_ASISTEN;
    }

    /**
     * Memeriksa apakah pengguna memiliki akses Dosen atau Asisten.
     */
    public function isInstructor(): bool
    {
        return in_array($this->role, [self::ROLE_DOSEN, self::ROLE_ASISTEN], true);
    }

    /**
     * Label representasi teks dari role pengguna.
     */
    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'Administrator',
            self::ROLE_DOSEN => 'Dosen Pengampu',
            self::ROLE_ASISTEN => 'Asisten Praktikum',
            default => ucfirst($this->role),
        };
    }
}
