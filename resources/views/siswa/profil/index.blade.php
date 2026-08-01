@extends('siswa.layout')

@section('content')

<div class="container-fluid">

    <h2 class="fw-bold mb-4">
        Profil Saya
    </h2>

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="text-center mb-4">

                <i class="bi bi-person-circle display-1 text-primary"></i>

            </div>

            <table class="table">

                <tr>
                    <th width="200">Nama</th>
                    <td>{{ $user->name }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $user->email }}</td>
                </tr>

                <tr>
                    <th>Role</th>
                    <td>{{ ucfirst($user->role) }}</td>
                </tr>

                <tr>
                    <th>Kelas</th>
                    <td>
                        {{ $user->kelas->nama_kelas ?? '-' }}
                    </td>
                </tr>

                <tr>
                    <th>Bergabung Sejak</th>
                    <td>
                        {{ $user->created_at->format('d F Y') }}
                    </td>
                </tr>

            </table>

        </div>

    </div>

</div>

@endsection