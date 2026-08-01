<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pengumpulan;
use Illuminate\Support\Facades\Auth;

class NilaiController extends Controller
{
    public function index()
    {
        $nilai = Pengumpulan::with('tugas')
            ->where('siswa_id', Auth::id())
            ->whereNotNull('nilai')
            ->latest()
            ->paginate(10);

        return view('siswa.nilai.index', compact('nilai'));
    }
}