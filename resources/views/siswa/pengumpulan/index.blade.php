@extends('siswa.layout')

@section('content')

<div class="container-fluid">

    <h2 class="fw-bold mb-4">
        Pengumpulan Saya
    </h2>

    <div class="card shadow-sm">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>No</th>
                        <th>Tugas</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($pengumpulan as $item)

                    <tr>

                        <td>
                            {{ $pengumpulan->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ $item->tugas->judul }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->submitted_at)->format('d M Y H:i') }}
                        </td>

                        <td>

                            @if($item->nilai !== null)

                                <span class="badge bg-success">
                                    Sudah Dinilai
                                </span>

                            @else

                                <span class="badge bg-warning text-dark">
                                    Menunggu Penilaian
                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('siswa.tugas.show', $item->tugas_id) }}"
                               class="btn btn-outline-primary btn-sm">

                                Detail

                            </a>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5" class="text-center py-4">

                            Belum ada pengumpulan.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="mt-3">

        {{ $pengumpulan->links() }}

    </div>

</div>

@endsection