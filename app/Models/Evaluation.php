<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evaluation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'report_id',
        'total_score',
        'final_score',
        'category',
        'conclusion',
        'limitations',
        'recommendations',
        'raw_response',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_score' => 'float',
            'final_score' => 'float',
            'limitations' => 'array',
            'recommendations' => 'array',
            'raw_response' => 'array',
        ];
    }

    /**
     * Relasi ke laporan praktikum terkait.
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    /**
     * Relasi ke 4 rincian evaluasi per kriteria rubrik.
     */
    public function details(): HasMany
    {
        return $this->hasMany(EvaluationDetail::class);
    }

    /**
     * Mengambil detail evaluasi berdasarkan kunci kriteria.
     */
    public function getDetailByKey(string $key): ?EvaluationDetail
    {
        return $this->details->firstWhere('criterion_key', $key);
    }

    /**
     * Warna badge kategori nilai untuk tampilan Tailwind CSS.
     */
    public function getCategoryBadgeAttribute(): array
    {
        return match ($this->category) {
            'Sangat Baik' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200', 'bar' => 'bg-emerald-500'],
            'Baik' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-200', 'bar' => 'bg-blue-500'],
            'Cukup' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-200', 'bar' => 'bg-amber-500'],
            'Kurang' => ['bg' => 'bg-orange-50', 'text' => 'text-orange-700', 'border' => 'border-orange-200', 'bar' => 'bg-orange-500'],
            default => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200', 'bar' => 'bg-rose-500'],
        };
    }
}
