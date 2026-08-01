<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawabanEssay extends Model
{
    protected $table = 'jawaban_essay';

    protected $fillable = [
        'pengumpulan_id',
        'soal_id',
        'jawaban'
    ];

    public function pengumpulan()
    {
        return $this->belongsTo(Pengumpulan::class);
    }

    public function soal()
    {
        return $this->belongsTo(Soal::class);
    }
}