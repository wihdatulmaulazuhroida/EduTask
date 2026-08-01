<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Soal;
use App\Models\Tugas;
use Illuminate\Http\Request;

class SoalController extends Controller
{
    // Menampilkan daftar soal berdasarkan tugas
    public function index(Tugas $tugas)
    {
        $soal = Soal::where('tugas_id', $tugas->id)
                    ->orderBy('urutan')
                    ->get();

        return view('guru.soal.index', compact('tugas', 'soal'));
    }

    // Simpan soal baru
    public function store(Request $request, Tugas $tugas)
    {
        $request->validate([
            'pertanyaan' => 'required'
        ]);

        Soal::create([
            'tugas_id'    => $tugas->id,
            'urutan'      => Soal::where('tugas_id', $tugas->id)->count() + 1,
            'pertanyaan'  => $request->pertanyaan,
        ]);

        return back()->with('success', 'Soal berhasil ditambahkan.');
    }

    // Form edit
    public function edit(Soal $soal)
    {
        return view('guru.soal.edit', compact('soal'));
    }

    public function preview(Tugas $tugas)
{
    $tugas->load('guru','kelas');

    $soal = Soal::where('tugas_id',$tugas->id)
                ->orderBy('urutan')
                ->get();

    return view('guru.soal.preview', compact('tugas','soal'));
}

    // Update soal
    public function update(Request $request, Soal $soal)
    {
        $request->validate([
            'pertanyaan' => 'required'
        ]);

        $soal->update([
            'pertanyaan' => $request->pertanyaan
        ]);

        return redirect()
            ->route('guru.soal.index', $soal->tugas_id)
            ->with('success', 'Soal berhasil diperbarui.');
    }

    // Hapus soal
    public function destroy(Soal $soal)
    {
        $tugas = $soal->tugas_id;

        $soal->delete();

        return redirect()
            ->route('guru.soal.index', $tugas)
            ->with('success', 'Soal berhasil dihapus.');
    }
}