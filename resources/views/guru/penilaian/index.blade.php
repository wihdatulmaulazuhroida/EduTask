@extends('guru.layout')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">

                Penilaian

            </h2>

            <p class="text-muted">

                Daftar seluruh hasil penilaian siswa.

            </p>

        </div>

    </div>

    {{-- Statistik --}}
    <div class="row mb-4">

        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <small class="text-muted">

                        Total Pengumpulan

                    </small>

                    <h2 class="fw-bold">

                        {{ $pengumpulan->count() }}

                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <small class="text-muted">

                        Sudah Dinilai

                    </small>

                    <h2 class="fw-bold text-success">

                        {{ $pengumpulan->whereNotNull('nilai')->count() }}

                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <small class="text-muted">

                        Belum Dinilai

                    </small>

                    <h2 class="fw-bold text-warning">

                        {{ $pengumpulan->whereNull('nilai')->count() }}

                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <small class="text-muted">

                        Nilai Rata-rata

                    </small>

                    <h2 class="fw-bold text-primary">

                        {{ number_format($pengumpulan->whereNotNull('nilai')->avg('nilai') ?? 0,1) }}

                    </h2>

                </div>

            </div>

        </div>

    </div>

    {{-- Tabel --}}
    <div class="card shadow-sm">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>No</th>

                        <th>Siswa</th>

                        <th>Tugas</th>

                        <th>Jenis</th>

                        <th>Nilai</th>


                    </tr>

                </thead>

                <tbody>

                @forelse($pengumpulan as $item)

                    <tr>

                        <td>

                            {{ $loop->iteration }}

                        </td>

                        <td>

                            {{ $item->siswa->name }}

                        </td>

                        <td>

                            {{ $item->tugas->judul }}

                        </td>

                        <td>

                            @if($item->tugas->jenis_tugas=='essay')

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

                            @if($item->nilai)

                                <span class="fw-bold">

                                    {{ $item->nilai }}

                                </span>

                            @else

                                -

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7"
                            class="text-center py-5">

                            Belum ada data penilaian.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection