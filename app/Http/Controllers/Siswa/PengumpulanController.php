<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pengumpulan;
use Illuminate\Support\Facades\Auth;

class PengumpulanController extends Controller
{
    public function index()
    {
        $pengumpulan = Pengumpulan::with('tugas')
            ->where('siswa_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('siswa.pengumpulan.index', compact('pengumpulan'));
    }
}