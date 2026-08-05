@extends('guru.layout')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">
                Penilaian Siswa
            </h2>

            <p class="text-muted mb-0">
                Daftar seluruh siswa berdasarkan kelas.
            </p>

        </div>

    </div>

    @foreach($kelas as $kls)

    <div class="card shadow-sm mb-4">

        <div class="card-header fw-bold">
            {{ $kls->nama_kelas }}
        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>
                        <th width="60">No</th>
                        <th>Nama Siswa</th>
                        <th>Email</th>
                        <th>Total Tugas</th>
                        <th>Sudah Dikerjakan</th>
                        <th>Sudah Dinilai</th>
                        <th width="120">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($kls->daftarSiswa as $siswa)

                    @php

                        $totalTugas = \App\Models\Tugas::where('kelas_id', $kls->id)->count();

                        $dikerjakan = \App\Models\Pengumpulan::where('siswa_id', $siswa->id)->count();

                        $dinilai = \App\Models\Pengumpulan::where('siswa_id', $siswa->id)
                                    ->whereNotNull('nilai')
                                    ->count();

                    @endphp

                    <tr>

                        <td>
                            {{ ($kls->daftarSiswa->currentPage() - 1) * $kls->daftarSiswa->perPage() + $loop->iteration }}
                        </td>

                        <td>
                            <strong>{{ $siswa->name }}</strong>
                        </td>

                        <td>
                            {{ $siswa->email }}
                        </td>

                        <td>
                            <span class="badge bg-secondary">
                                {{ $totalTugas }}
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-primary">
                                {{ $dikerjakan }}
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-success">
                                {{ $dinilai }}
                            </span>
                        </td>

                        <td>

                            <a href="{{ route('guru.penilaian.show', $siswa->id) }}"
                               class="btn btn-primary btn-sm">

                                Detail

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="text-center py-4">

                            Belum ada siswa.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="card-footer bg-white d-flex justify-content-end">

            {{ $kls->daftarSiswa->links() }}

        </div>

    </div>

    @endforeach

</div>

@endsection