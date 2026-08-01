@extends('siswa.layout')

@section('content')

<div class="container-fluid">

    <h2 class="fw-bold mb-4">
        Nilai Saya
    </h2>

    <div class="card shadow-sm">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>No</th>
                        <th>Tugas</th>
                        <th>Nilai</th>
                        <th>Komentar</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($nilai as $item)

                    <tr>

                        <td>{{ $nilai->firstItem() + $loop->index }}</td>

                        <td>{{ $item->tugas->judul }}</td>

                        <td>

                            <span class="badge bg-success">

                                {{ $item->nilai }}

                            </span>

                        </td>

                        <td>

                            {{ $item->komentar ?? '-' }}

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="4" class="text-center py-4">

                            Belum ada nilai.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="mt-3">

        {{ $nilai->links() }}

    </div>

</div>

@endsection