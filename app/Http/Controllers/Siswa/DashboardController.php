<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pengumpulan;
use App\Models\Tugas;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $kelasId = Auth::user()->kelas_id;
        $siswaId = Auth::id();

        $tugasAktif = Tugas::where('kelas_id', $kelasId)
            ->where('deadline', '>=', now())
            ->count();

        $sudahDikerjakan = Pengumpulan::where('siswa_id', $siswaId)
            ->count();

        $belumDikerjakan = $tugasAktif - $sudahDikerjakan;

        if ($belumDikerjakan < 0) {
            $belumDikerjakan = 0;
        }

        $sudahDinilai = Pengumpulan::where('siswa_id', $siswaId)
            ->whereNotNull('nilai')
            ->count();

        return view('siswa.dashboard', compact(
            'tugasAktif',
            'sudahDikerjakan',
            'belumDikerjakan',
            'sudahDinilai'
        ));
    }
}