<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Material extends Model
{
    protected $fillable = [
        'module_id',
        'judul',
        'konten',
        'dibuat_oleh',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function testSession(): HasOne
    {
        return $this->hasOne(TestSession::class);
    }

    public function hasTest(): bool
    {
        return $this->testSession()->exists();
    }
}
