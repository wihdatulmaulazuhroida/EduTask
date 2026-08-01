<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumpulan extends Model
{
    protected $table = 'pengumpulan';

    protected $fillable = [
        'tugas_id',
        'siswa_id',
        'foto',
        'nilai',
        'komentar',
        'status',
        'submitted_at'
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class);
    }

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function jawabanEssay()
    {
        return $this->hasMany(JawabanEssay::class);
    }
}