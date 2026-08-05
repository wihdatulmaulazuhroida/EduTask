<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\Pengumpulan;
use App\Models\JawabanEssay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TugasController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $search = $request->search;

        $tugas = Tugas::with(['guru', 'kelas'])
            ->with([
                'pengumpulan' => function ($query) {
                    $query->where('siswa_id', Auth::id());
                }
            ])
            ->where('kelas_id', Auth::user()->kelas_id)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                        ->orWhere('jenis_tugas', 'like', "%{$search}%")
                        ->orWhereHas('guru', function ($guru) use ($search) {
                            $guru->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('siswa.tugas.index', compact('tugas'));
    }

    public function show(Tugas $tugas)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        if ($user->role != 'siswa') {
            abort(403);
        }

        if ($tugas->kelas_id != $user->kelas_id) {
            abort(403);
        }

        $tugas->load([
            'guru',
            'kelas',
            'soal'
        ]);

        $pengumpulan = Pengumpulan::where('tugas_id', $tugas->id)
            ->where('siswa_id', $user->id)
            ->first();

        return view('siswa.tugas.show', compact(
            'tugas',
            'pengumpulan'
        ));
    }

    public function submitEssay(Request $request, Tugas $tugas)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'jawaban' => 'required|array'
        ]);

        DB::beginTransaction();

        try {

            $pengumpulan = Pengumpulan::create([
                'tugas_id' => $tugas->id,
                'siswa_id' => Auth::id(),
                'status' => 'sudah_mengumpulkan',
                'submitted_at' => Carbon::now(),
            ]);

            foreach ($request->jawaban as $soalId => $jawaban) {

                JawabanEssay::create([
                    'pengumpulan_id' => $pengumpulan->id,
                    'soal_id' => $soalId,
                    'jawaban' => $jawaban,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('siswa.tugas.show', $tugas->id)
                ->with('success', 'Jawaban berhasil dikumpulkan.');
        } catch (\Exception $e) {

            DB::rollback();

            return back()->with('error', $e->getMessage());
        }
    }

    public function submitUpload(Request $request, Tugas $tugas)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'foto' => 'required|image|max:2048'
        ]);

        $namaFile = time() . '.' . $request->foto->extension();

        $request->foto->move(public_path('upload/tugas'), $namaFile);

        Pengumpulan::create([
            'tugas_id' => $tugas->id,
            'siswa_id' => Auth::id(),
            'foto' => $namaFile,
            'status' => 'sudah_mengumpulkan',
            'submitted_at' => Carbon::now(),
        ]);

        return redirect()
            ->route('siswa.tugas.show', $tugas->id)
            ->with('success', 'Tugas berhasil dikumpulkan.');
    }
}