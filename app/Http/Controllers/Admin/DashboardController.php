<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\User;

class DashboardController extends Controller
{


public function index()
{
    $jumlahGuru = User::where('role', 'guru')->count();
    $jumlahSiswa = User::where('role', 'siswa')->count();
    $jumlahAdmin = User::where('role', 'admin')->count();

    $pending = User::where('role', 'siswa')
        ->where('status', 'pending')
        ->count();

    $kelas = Kelas::withCount([
        'users as jumlah_siswa' => function ($query) {
            $query->where('role', 'siswa')
                  ->where('status', 'aktif');
        }
    ])->get();

    return view('admin.dashboard', compact(
        'jumlahGuru',
        'jumlahSiswa',
        'jumlahAdmin',
        'pending',
        'kelas'
    ));
}
}