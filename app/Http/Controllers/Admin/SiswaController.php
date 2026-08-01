<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\User;

class SiswaController extends Controller
{
    public function index()
    {
        $kelas = Kelas::withCount([
            'users as jumlah_siswa' => function ($query) {
                $query->where('role', 'siswa');
            },
            'users as pending' => function ($query) {
                $query->where('role', 'siswa')
                      ->where('status', 'pending');
            }
        ])->get();

        return view('admin.siswa.index', compact('kelas'));
    }

    public function show(Request $request, $id)
{
    $kelas = Kelas::findOrFail($id);

    $pending = User::where('kelas_id', $id)
        ->where('role', 'siswa')
        ->where('status', 'pending')
        ->orderBy('nomor_absen')
        ->get();

    $search = $request->search;

    $aktif = User::where('kelas_id', $id)
        ->where('role', 'siswa')
        ->where('status', 'aktif')
        ->when($search, function ($query) use ($search) {

            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nomor_absen', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");

            });

        })
        ->orderBy('nomor_absen')
        ->paginate(10)
        ->withQueryString();

    return view('admin.siswa.show', compact(
        'kelas',
        'pending',
        'aktif'
    ));
}

    public function approve($id)
    {
        $user = User::findOrFail($id);

        $user->status = 'aktif';

        $user->save();

        return back()->with('success', 'Siswa berhasil diapprove.');
    }

    public function create()
{
    $kelas = Kelas::all();

    return view('admin.siswa.create', compact('kelas'));
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
        'kelas_id' => 'required',
        'nomor_absen' => [
            'required',
            'integer',
            \Illuminate\Validation\Rule::unique('users')
                ->where(function ($query) use ($request) {
                    return $query->where('kelas_id', $request->kelas_id);
                }),
        ],
        'password' => 'required|min:6|confirmed',
    ],[
        'email.unique' => 'Email sudah digunakan.',
        'nomor_absen.unique' => 'Nomor absen sudah digunakan di kelas tersebut.',
        'password.confirmed' => 'Konfirmasi password tidak sama.',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'kelas_id' => $request->kelas_id,
        'nomor_absen' => $request->nomor_absen,
        'password' => $request->password,
        'role' => 'siswa',
        'status' => 'aktif',
    ]);

    return redirect()
        ->route('admin.siswa')
        ->with('success', 'Siswa berhasil ditambahkan.');
}

    public function edit($id)
    {
        $siswa = User::findOrFail($id);
        $kelas = Kelas::all();

        return view('admin.siswa.edit', compact('siswa', 'kelas'));
    }

        public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'kelas_id' => 'required',
            'nomor_absen' => [
                'required',
                'integer',
                'min:1',
                'unique:users,nomor_absen,' . $id . ',id,kelas_id,' . $request->kelas_id
            ],
        ],[
            'nomor_absen.unique' => 'Nomor absen tersebut sudah digunakan di kelas ini.'
        ]);

        $siswa = User::findOrFail($id);

        $siswa->update([
            'name' => $request->name,
            'email' => $request->email,
            'kelas_id' => $request->kelas_id,
            'nomor_absen' => $request->nomor_absen,
        ]);

        return redirect()
            ->route('admin.siswa.show', $request->kelas_id)
            ->with('success', 'Data siswa berhasil diubah.');
    }
}
