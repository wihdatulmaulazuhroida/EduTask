@extends('guru.layout')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">Detail Penilaian</h2>
            <p class="text-muted">{{ $siswa->name }}</p>
        </div>

        <a href="{{ route('guru.penilaian.index') }}"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

    </div>

    <div class="card shadow-sm mb-4">

        <div class="card-header fw-bold">
            Informasi Siswa
        </div>

        <div class="card-body">

            <table class="table mb-0">

                <tr>
                    <th width="180">Nama</th>
                    <td>{{ $siswa->name }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $siswa->email }}</td>
                </tr>

                <tr>
                    <th>Kelas</th>
                    <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                </tr>

            </table>

        </div>

    </div>

    <div class="card shadow-sm">

        <div class="card-header fw-bold">
            Daftar Tugas
        </div>

        <div class="table-responsive">

            <table class="table table-hover mb-0">

                <thead class="table-light">

                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Jenis</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Nilai</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                @foreach($tugas as $item)

                    @php

                        $pengumpulan = $item->pengumpulan
                            ->where('siswa_id', $siswa->id)
                            ->first();

                    @endphp

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->judul }}</td>

                        <td>

                            @if($item->jenis_tugas == 'essay')

                                <span class="badge bg-primary">
                                    Essay
                                </span>

                            @else

                                <span class="badge bg-success">
                                    Upload
                                </span>

                            @endif

                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->deadline)->format('d M Y') }}
                        </td>

                        <td>

                            @if($pengumpulan)

                                <span class="badge bg-success">
                                    Sudah Mengumpulkan
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Belum Mengumpulkan
                                </span>

                            @endif

                        </td>

                        <td>

                            @if($pengumpulan && $pengumpulan->nilai !== null)

                                <span class="badge bg-primary">
                                    {{ $pengumpulan->nilai }}
                                </span>

                            @else

                                -
                            @endif

                        </td>

                        <td>

                            @if($pengumpulan)

                                <a href="{{ route('guru.pengumpulan.show', $pengumpulan->id) }}"
                                   class="btn btn-primary btn-sm">

                                    Detail

                                </a>

                            @else

                                <button class="btn btn-secondary btn-sm" disabled>
                                    Belum Ada
                                </button>

                            @endif

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection