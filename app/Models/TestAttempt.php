<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestAttempt extends Model
{
    protected $fillable = [
        'test_session_id',
        'jawaban_user',
        'skor',
        'status',
        'kriteria_hasil',
        'feedback_kesalahan',
        'saran_perbaikan',
    ];

    protected function casts(): array
    {
        return [
            'skor' => 'integer',
            'kriteria_hasil' => 'array',
        ];
    }

    public function testSession(): BelongsTo
    {
        return $this->belongsTo(TestSession::class);
    }

    /**
     * Tentukan status berdasarkan skor dan threshold dari config.
     */
    public static function resolveStatus(int $skor): string
    {
        $threshold = (int) config('services.eval.pass_threshold', 75);

        if ($skor >= $threshold) {
            return 'lulus';
        }

        if ($skor >= 50) {
            return 'hampir';
        }

        return 'gagal';
    }
}
