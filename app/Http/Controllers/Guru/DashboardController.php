<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Pengumpulan;
use App\Models\Tugas;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $guru = Auth::id();

        $search = request('search');

        $totalTugas = Tugas::where('guru_id', $guru)->count();

        $tugasAktif = Tugas::where('guru_id', $guru)
            ->where('deadline', '>=', now())
            ->count();

        $tugasSelesai = Tugas::where('guru_id', $guru)
            ->where('deadline', '<', now())
            ->count();

        $belumDinilai = Pengumpulan::whereHas('tugas', function ($query) use ($guru) {
                $query->where('guru_id', $guru);
            })
            ->whereNull('nilai')
            ->count();

        $tugasTerbaru = Tugas::with('kelas')
            ->where('guru_id', $guru)
            ->when($search, function ($query) use ($search) {
                $query->where('judul', 'like', '%' . $search . '%');
            })
            ->latest()
            ->take(5)
            ->get();

        return view('guru.dashboard', [
            'totalTugas'   => $totalTugas,
            'tugasAktif'   => $tugasAktif,
            'tugasSelesai' => $tugasSelesai,
            'belumDinilai' => $belumDinilai,
            'tugasTerbaru' => $tugasTerbaru,
            'search'       => $search,
        ]);
    }
}