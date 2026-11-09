<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'activity',
        'description',
    ];

    /**
     * Relasi ke pengguna pelaku aktivitas.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper statis untuk mencatat log aktivitas sistem secara cepat.
     */
    public static function record(?int $userId, string $activity, ?string $description = null): static
    {
        return static::create([
            'user_id' => $userId,
            'activity' => $activity,
            'description' => $description,
        ]);
    }
}
