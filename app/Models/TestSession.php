<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TestSession extends Model
{
    protected $fillable = [
        'material_id',
        'kasus',
        'kriteria_kelulusan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'kriteria_kelulusan' => 'array',
        ];
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(TestAttempt::class)->latest();
    }

    public function latestAttempt(): HasOne
    {
        return $this->hasOne(TestAttempt::class)->latestOfMany();
    }
}
