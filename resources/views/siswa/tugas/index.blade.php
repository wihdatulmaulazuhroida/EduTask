@extends('siswa.layout')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                Tugas Saya
            </h2>

            <p class="text-muted mb-0">
                Daftar tugas yang diberikan oleh guru.
            </p>

        </div>

    </div>

    {{-- Search --}}
    <div class="card border-0 shadow-sm mb-3">

        <div class="card-body">

            <form method="GET">

                <div class="input-group">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari judul tugas..."
                        value="{{ request('search') }}">

                    <button class="btn btn-primary">

                        <i class="bi bi-search"></i>

                        Cari

                    </button>

                </div>

            </form>

        </div>

    </div>

    {{-- Table --}}
    <div class="card border-0 shadow-sm">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th width="60">No</th>
                        <th>Judul</th>
                        <th>Jenis</th>
                        <th>Guru</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th width="140">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($tugas as $item)

                    <tr>

                        <td>
                            {{ $tugas->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ $item->judul }}
                        </td>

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

                        <td>
                            {{ $item->guru->name }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->deadline)->format('d M Y') }}
                        </td>

                        <td>

                            @if($item->pengumpulan->isNotEmpty())

                                <span class="badge bg-success">
                                    Sudah Dikumpulkan
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Belum Dikumpulkan
                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('siswa.tugas.show', $item->id) }}"
                               class="btn btn-outline-primary btn-sm">

                                <i class="bi bi-eye"></i>

                                Detail

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="text-center py-5 text-muted">

                            <i class="bi bi-journal-x fs-1 d-block mb-2"></i>

                            Belum ada tugas.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="mt-4 d-flex justify-content-end">

        {{ $tugas->links() }}

    </div>

</div>

@endsection