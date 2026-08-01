<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Pengumpulan;

class PenilaianController extends Controller
{
    public function index()
    {
        $pengumpulan = Pengumpulan::with([
            'tugas',
            'siswa'
        ])
        ->latest()
        ->get();

        return view('guru.penilaian.index', compact('pengumpulan'));
    }
}