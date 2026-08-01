<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    // Halaman daftar guru
    public function index(Request $request)
    {
        $search = $request->search;

        $guru = User::where('role', 'guru')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                      ->orWhere('email', 'like', "%$search%")
                      ->orWhere('kode_guru', 'like', "%$search%");
                });
            })
            ->orderBy('kode_guru')
            ->paginate(10);

        return view('admin.guru.index', compact('guru'));
    }

    // Halaman tambah guru
    public function create()
    {
        return view('admin.guru.create');
    }

    // Simpan guru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'kode_guru' => 'required|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'kode_guru' => $request->kode_guru,
            'password' => $request->password,
            'role' => 'guru'
        ]);

        return redirect()
            ->route('admin.guru')
            ->with('success', 'Guru berhasil ditambahkan.');
    }

    // Halaman edit
    public function edit($id)
    {
        $guru = User::findOrFail($id);

        return view('admin.guru.edit', compact('guru'));
    }

    // Update guru
    public function update(Request $request, $id)
    {
        $guru = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $guru->id,
            'kode_guru' => 'required|unique:users,kode_guru,' . $guru->id,
        ]);

        $guru->name = $request->name;
        $guru->email = $request->email;
        $guru->kode_guru = $request->kode_guru;

        if ($request->password != null) {
            $guru->password = $request->password;
        }

        $guru->save();

        return redirect()
            ->route('admin.guru')
            ->with('success', 'Data guru berhasil diubah.');
    }

    // Hapus guru
    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return back()->with('success', 'Guru berhasil dihapus.');
    }
}