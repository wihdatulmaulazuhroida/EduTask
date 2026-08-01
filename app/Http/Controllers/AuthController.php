<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Halaman Login
    public function login()
    {
        return view('auth.login');
    }

    // Proses Login
    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || $user->password != $request->password) {
            return back()->with('error', 'Email atau Password salah.');
        }

        // Khusus siswa yang belum di-approve
        if ($user->isSiswa() && $user->status == 'pending') {
            return back()->with('error', 'Akun Anda belum disetujui Admin.');
        }

        Auth::login($user);

        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isGuru()) {
            return redirect()->route('guru.dashboard');
        }

        return redirect()->route('siswa.dashboard');
    }

    // Halaman Register
    public function register()
    {
        $kelas = Kelas::all();

        return view('auth.register', compact('kelas'));
    }

    // Proses Register
    public function storeRegister(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'kelas_id' => 'required',
            'nomor_absen' => [
                'required',
                'integer',
                'min:1',
                'unique:users,nomor_absen,NULL,id,kelas_id,' . $request->kelas_id
            ],
            'password' => 'required|min:6|confirmed'
        ],[
            'nomor_absen.unique' => 'Nomor absen tersebut sudah digunakan di kelas ini.'
        ]);

        User::create([
            'kelas_id'      => $request->kelas_id,
            'nomor_absen'   => $request->nomor_absen,
            'name'          => $request->name,
            'email'         => $request->email,
            'password'      => $request->password,
            'role'          => 'siswa',
            'status'        => 'pending'
        ]);

        return redirect('/login')->with(
            'success',
            'Register berhasil. Silakan tunggu akun Anda disetujui Admin.'
        );
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}