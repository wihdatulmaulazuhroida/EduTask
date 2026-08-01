<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    protected $table = 'soal';

    protected $fillable = [
        'tugas_id',
        'urutan',
        'pertanyaan',
        'poin'
    ];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class);
    }

    public function jawabanEssay()
    {
        return $this->hasMany(JawabanEssay::class);
    }
}