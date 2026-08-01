<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumpulan', function (Blueprint $table) {

            $table->id();

            $table->foreignId('tugas_id')
                ->constrained('tugas')
                ->cascadeOnDelete();

            $table->foreignId('siswa_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('foto')->nullable();

            $table->integer('nilai')->nullable();

            $table->text('komentar')->nullable();

            $table->enum('status', [
                'belum_mengumpulkan',
                'sudah_mengumpulkan',
                'sudah_dinilai'
            ])->default('belum_mengumpulkan');

            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumpulan');
    }
};