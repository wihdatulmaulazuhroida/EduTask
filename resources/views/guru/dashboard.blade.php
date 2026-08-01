@extends('guru.layout')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold mb-0">
            Dashboard Guru
        </h2>

    </div>

    {{-- Statistik --}}
    <div class="row g-4">

        <div class="col-lg-3 col-md-6">

            <div class="card bg-primary text-white border-0 shadow h-100">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-white-50">
                            Total Tugas
                        </small>

                        <h2 class="fw-bold mb-0 mt-2">
                            {{ $totalTugas }}
                        </h2>

                    </div>

                    <i class="bi bi-journal-text fs-1 opacity-50"></i>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card bg-success text-white border-0 shadow h-100">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-white-50">
                            Tugas Aktif
                        </small>

                        <h2 class="fw-bold mb-0 mt-2">
                            {{ $tugasAktif }}
                        </h2>

                    </div>

                    <i class="bi bi-check-circle-fill fs-1 opacity-50"></i>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card bg-danger text-white border-0 shadow h-100">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-white-50">
                            Tugas Selesai
                        </small>

                        <h2 class="fw-bold mb-0 mt-2">
                            {{ $tugasSelesai }}
                        </h2>

                    </div>

                    <i class="bi bi-clipboard2-check-fill fs-1 opacity-50"></i>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card bg-warning border-0 shadow h-100">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-dark opacity-75">
                            Belum Dinilai
                        </small>

                        <h2 class="fw-bold mb-0 mt-2">
                            {{ $belumDinilai }}
                        </h2>

                    </div>

                    <i class="bi bi-hourglass-split fs-1 text-dark opacity-50"></i>

                </div>

            </div>

        </div>

    </div>

    {{-- Tugas Terbaru --}}
<div class="d-flex justify-content-between align-items-center mt-5 mb-3">

    <h4 class="fw-bold mb-0">

        Tugas Terbaru

    </h4>

    <form action="{{ route('guru.dashboard') }}"
          method="GET"
          class="d-flex"
          style="width: 320px;">

        <input
            type="text"
            name="search"
            class="form-control me-2"
            placeholder="Cari judul tugas..."
            value="{{ $search }}">

        <button
            type="submit"
            class="btn btn-primary">

            <i class="bi bi-search"></i>

        </button>

    </form>

</div>

<div class="card shadow border-0">

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">

                <tr>

                    <th width="60">No</th>

                    <th>Judul Tugas</th>

                    <th>Jenis</th>

                    <th>Kelas</th>

                    <th>Deadline</th>

                    <th width="140">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($tugasTerbaru as $item)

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

                                Upload File

                            </span>

                        @endif

                    </td>

                    <td>{{ $item->kelas->nama_kelas }}</td>

                    <td>{{ \Carbon\Carbon::parse($item->deadline)->format('d M Y') }}</td>

                    <td>

                        <a href="{{ route('tugas.show', $item->id) }}"
                           class="btn btn-outline-primary btn-sm">

                            <i class="bi bi-eye"></i>

                            Detail

                        </a>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="text-center py-5 text-muted">

                        <i class="bi bi-journal-x fs-1 d-block mb-2"></i>

                        Tidak ada tugas yang sesuai.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>
@endsection