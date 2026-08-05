<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class);
    }
    public function siswa()
{
    return $this->hasMany(User::class);
}
}