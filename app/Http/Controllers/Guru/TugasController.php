<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class TugasController extends Controller
{
    // Menampilkan daftar tugas
    public function index(Request $request)
{
    $search = $request->search;

    $tugas = Tugas::with('kelas')
        ->where('guru_id', Auth::id())
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('jenis_tugas', 'like', "%{$search}%")
                  ->orWhereHas('kelas', function ($kelas) use ($search) {
                      $kelas->where('nama_kelas', 'like', "%{$search}%");
                  });
            });
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('guru.tugas.index', compact('tugas'));
}

    // Form tambah tugas
    public function create()
    {
        $kelas = Kelas::all();

        return view('guru.tugas.create', compact('kelas'));
    }

    // Simpan tugas
    public function store(Request $request)
{
    $request->validate([
        'kelas_id' => 'required',
        'judul' => 'required|max:255',
        'deskripsi' => 'required',
        'jenis_tugas' => 'required|in:essay,upload',
        'deadline' => 'required|date',
    ]);

    $tugas = Tugas::create([
        'guru_id' => Auth::id(),
        'kelas_id' => $request->kelas_id,
        'judul' => $request->judul,
        'deskripsi' => $request->deskripsi,
        'jenis_tugas' => $request->jenis_tugas,
        'deadline' => $request->deadline,
    ]);

    // Nanti kalau sudah ada CRUD Soal
    // tinggal aktifkan ini
    
    if ($tugas->jenis_tugas == 'essay') {
        return redirect()->route('guru.soal.index', $tugas->id);
    }
    

    return redirect()
        ->route('tugas.index')
        ->with('success', 'Tugas berhasil ditambahkan.');
}

    // Detail tugas
    public function show($id)
{
    $tugas = Tugas::with('kelas')->findOrFail($id);

    return view('guru.tugas.show', compact('tugas'));
}

    // Form edit
    public function edit($id)
{
    $tugas = Tugas::findOrFail($id);
    $kelas = Kelas::all();

    return view('guru.tugas.edit', compact('tugas', 'kelas'));
}

    // Update tugas
    public function update(Request $request, $id)
{
    $request->validate([
        'kelas_id' => 'required',
        'judul' => 'required|max:255',
        'deskripsi' => 'required',
        'jenis_tugas' => 'required|in:essay,upload',
        'deadline' => 'required|date',
    ]);

    $tugas = Tugas::findOrFail($id);

    $tugas->update([
        'kelas_id' => $request->kelas_id,
        'judul' => $request->judul,
        'deskripsi' => $request->deskripsi,
        'jenis_tugas' => $request->jenis_tugas,
        'deadline' => $request->deadline,
    ]);

    return redirect()
        ->route('tugas.index')
        ->with('success', 'Tugas berhasil diperbarui.');
}

    // Hapus tugas
    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);

        $tugas->delete();

        return redirect()
            ->route('tugas.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }

    public function qrcode(Tugas $tugas)
    {
        return view('guru.tugas.qrcode', compact('tugas'));
    }
}