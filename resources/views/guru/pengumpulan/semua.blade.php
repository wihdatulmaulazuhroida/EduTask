@extends('guru.layout')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">

                Pengumpulan Tugas

            </h2>

            <p class="text-muted mb-0">

                Daftar seluruh tugas yang telah dikumpulkan siswa.

            </p>

        </div>

    </div>

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    <div class="card shadow-sm">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th width="70">

                            No

                        </th>

                        <th>

                            Siswa

                        </th>

                        <th>

                            Tugas

                        </th>

                        <th>

                            Jenis

                        </th>

                        <th>

                            Tanggal Kumpul

                        </th>

                        <th>

                            Status

                        </th>

                        <th width="120">

                            Aksi

                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($pengumpulan as $item)

                    <tr>

                        <td>

                            {{ $pengumpulan->firstItem() + $loop->index }}

                        </td>

                        <td>

                            {{ $item->siswa->name }}

                        </td>

                        <td>

                            {{ $item->tugas->judul }}

                        </td>

                        <td>

                            @if($item->tugas->jenis_tugas == 'essay')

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

                            {{ \Carbon\Carbon::parse($item->submitted_at)->format('d M Y H:i') }}

                        </td>

                        <td>

                            @if($item->nilai)

                                <span class="badge bg-success">

                                    Sudah Dinilai

                                </span>

                            @else

                                <span class="badge bg-warning text-dark">

                                    Belum Dinilai

                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('guru.pengumpulan.show',$item->id) }}"
                               class="btn btn-primary btn-sm">

                                <i class="bi bi-eye"></i>

                                Detail

                            </a>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7"
                            class="text-center py-5 text-muted">

                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>

                            Belum ada pengumpulan tugas.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="mt-4 d-flex justify-content-end">

        {{ $pengumpulan->links() }}

    </div>

</div>

@endsection