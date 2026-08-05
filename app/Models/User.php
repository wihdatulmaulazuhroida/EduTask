<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass Assignment
     */
    protected $fillable = [
        'kelas_id',
        'nomor_absen',
        'kode_guru',
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    /**
     * Hidden Attributes
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast Attributes
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke tabel kelas
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    /**
     * Relasi guru memiliki banyak tugas
     */
    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'guru_id');
    }

    /**
     * Relasi siswa memiliki banyak pengumpulan
     */
    public function pengumpulan()
    {
        return $this->hasMany(Pengumpulan::class, 'siswa_id');
    }

    

    /**
     * Cek role admin
     */
    public function isAdmin()
    {
        return $this->role == 'admin';
    }

    /**
     * Cek role guru
     */
    public function isGuru()
    {
        return $this->role == 'guru';
    }

    /**
     * Cek role siswa
     */
    public function isSiswa()
    {
        return $this->role == 'siswa';
    }
}