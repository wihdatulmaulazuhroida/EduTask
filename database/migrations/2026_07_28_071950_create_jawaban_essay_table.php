<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jawaban_essay', function (Blueprint $table) {

            $table->id();

            $table->foreignId('pengumpulan_id')
                ->constrained('pengumpulan')
                ->cascadeOnDelete();

            $table->foreignId('soal_id')
                ->constrained('soal')
                ->cascadeOnDelete();

            $table->longText('jawaban');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jawaban_essay');
    }
};