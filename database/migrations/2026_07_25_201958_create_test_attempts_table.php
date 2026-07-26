<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_session_id')->constrained()->cascadeOnDelete();
            $table->longText('jawaban_user');
            $table->unsignedTinyInteger('skor')->default(0);
            $table->enum('status', ['lulus', 'hampir', 'gagal'])->default('gagal');
            $table->jsonb('kriteria_hasil');
            $table->text('feedback_kesalahan')->nullable();
            $table->text('saran_perbaikan')->nullable();
            $table->timestamps();
        });

        // GIN index untuk query kriteria_hasil
        DB::statement('CREATE INDEX idx_test_attempts_kriteria_hasil ON test_attempts USING GIN (kriteria_hasil)');
    }

    public function down(): void
    {
        Schema::dropIfExists('test_attempts');
    }
};
