<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->text('kasus');
            $table->jsonb('kriteria_kelulusan');
            $table->enum('status', ['pending', 'generated'])->default('generated');
            $table->timestamps();
        });

        // GIN index untuk performa query JSONB
        DB::statement('CREATE INDEX idx_test_sessions_kriteria ON test_sessions USING GIN (kriteria_kelulusan)');
    }

    public function down(): void
    {
        Schema::dropIfExists('test_sessions');
    }
};
