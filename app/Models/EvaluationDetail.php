<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluationDetail extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'evaluation_id',
        'criterion_key',
        'criterion_name',
        'score',
        'findings',
        'evidence',
        'weaknesses',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'evidence' => 'array',
        ];
    }

    /**
     * Relasi ke entitas evaluasi utama.
     */
    public function evaluation(): BelongsTo
    {
        return $this->belongsTo(Evaluation::class);
    }

    /**
     * Menghitung persentase skor (maksimal 5 = 100%).
     */
    public function getPercentageAttribute(): float
    {
        return round(($this->score / 5) * 100, 1);
    }

    /**
     * Warna representasi skor untuk progress bar UI.
     */
    public function getProgressBarColorAttribute(): string
    {
        return match ($this->score) {
            5 => 'bg-emerald-500',
            4 => 'bg-blue-500',
            3 => 'bg-amber-500',
            2 => 'bg-orange-500',
            default => 'bg-rose-500',
        };
    }
}
