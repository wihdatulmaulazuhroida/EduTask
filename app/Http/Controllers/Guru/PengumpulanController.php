<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Pengumpulan;
use App\Models\Tugas;
use Illuminate\Http\Request;

class PengumpulanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Semua Pengumpulan
    |--------------------------------------------------------------------------
    */

    public function semua()
    {
        $pengumpulan = Pengumpulan::with([
            'tugas',
            'siswa'
        ])
        ->latest()
        ->paginate(10);

        return view('guru.pengumpulan.semua', compact('pengumpulan'));
    }

    /*
    |--------------------------------------------------------------------------
    | Pengumpulan berdasarkan tugas
    |--------------------------------------------------------------------------
    */

    public function index(Tugas $tugas)
    {
        $pengumpulan = Pengumpulan::with('siswa')
            ->where('tugas_id', $tugas->id)
            ->latest()
            ->get();

        return view('guru.pengumpulan.index', compact(
            'tugas',
            'pengumpulan'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Detail Pengumpulan
    |--------------------------------------------------------------------------
    */

    public function show(Pengumpulan $pengumpulan)
    {
        $pengumpulan->load([
            'siswa',
            'tugas',
            'jawabanEssay.soal'
        ]);

        return view('guru.pengumpulan.show', compact(
            'pengumpulan'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan Nilai
    |--------------------------------------------------------------------------
    */

    public function nilai(Request $request, Pengumpulan $pengumpulan)
    {
        $request->validate([
            'nilai' => 'required|numeric|min:0|max:100',
            'komentar' => 'nullable|string'
        ]);

        $pengumpulan->update([
            'nilai'     => $request->nilai,
            'komentar'  => $request->komentar,
            'status'    => 'sudah_dinilai',
        ]);

        return redirect()
            ->back()
            ->with('success', 'Nilai berhasil disimpan.');
    }
}