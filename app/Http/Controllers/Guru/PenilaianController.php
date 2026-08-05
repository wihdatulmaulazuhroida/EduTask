<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\User;
use App\Models\Tugas;
use App\Models\Pengumpulan;

class PenilaianController extends Controller
{
    public function index()
{
    $kelas = Kelas::orderBy('nama_kelas')->get();

    foreach ($kelas as $item) {

        $item->daftarSiswa = $item->siswa()
            ->where('role', 'siswa')
            ->orderBy('name')
            ->paginate(
                5,
                ['*'],
                'page_kelas_'.$item->id
            );

    }

    return view('guru.penilaian.index', compact('kelas'));
}

    public function show(User $siswa)
{
    $tugas = Tugas::with('pengumpulan')
        ->where('kelas_id', $siswa->kelas_id)
        ->orderBy('deadline')
        ->get();

    return view('guru.penilaian.show', compact(
        'siswa',
        'tugas'
    ));
}
}