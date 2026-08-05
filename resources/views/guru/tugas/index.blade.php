@extends('guru.layout')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                Daftar Tugas
            </h2>

            <p class="text-muted mb-0">
                Kelola seluruh tugas yang telah dibuat.
            </p>

        </div>

        <div class="d-flex align-items-center">

            <form action="{{ route('tugas.index') }}"
                  method="GET"
                  class="d-flex me-2">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari judul tugas..."
                       value="{{ request('search') }}">

                <button type="submit"
                        class="btn btn-outline-primary ms-2">

                    <i class="bi bi-search"></i>

                </button>

            </form>

            <a href="{{ route('tugas.create') }}"
               class="btn btn-primary">

                <i class="bi bi-plus-circle me-1"></i>

                Tambah

            </a>

        </div>

    </div>

    {{-- Alert --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            <i class="bi bi-check-circle me-2"></i>

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>

        </div>

    @endif

    {{-- Table --}}
    <div class="card border-0 shadow-sm">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th width="60">No</th>
                        <th>Judul Tugas</th>
                        <th>Jenis</th>
                        <th>Kelas</th>
                        <th>Deadline</th>
                        <th width="230" class="text-center">Aksi</th>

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

                            {{ $item->kelas->nama_kelas }}

                        </td>

                        <td>

                            {{ \Carbon\Carbon::parse($item->deadline)->format('d M Y') }}

                        </td>

                        <td class="text-center">

                            {{-- Preview --}}
                            @if($item->jenis_tugas == 'essay')

                                <a href="{{ route('guru.soal.preview',$item->id) }}"
                                   class="btn btn-outline-primary btn-sm"
                                   title="Preview">

                                    <i class="bi bi-eye"></i>

                                </a>

                            @else

                                <a href="{{ route('tugas.show',$item->id) }}"
                                   class="btn btn-outline-primary btn-sm"
                                   title="Detail">

                                    <i class="bi bi-eye"></i>

                                </a>

                            @endif


                            {{-- Edit --}}
                            @if($item->jenis_tugas == 'essay')

                                <a href="{{ route('guru.soal.index',$item->id) }}"
                                   class="btn btn-outline-warning btn-sm"
                                   title="Kelola Soal">

                                    <i class="bi bi-pencil"></i>

                                </a>

                            @else

                                <a href="{{ route('tugas.edit',$item->id) }}"
                                   class="btn btn-outline-warning btn-sm"
                                   title="Edit">

                                    <i class="bi bi-pencil"></i>

                                </a>

                            @endif


                            {{-- Hapus --}}
                            <form action="{{ route('tugas.destroy',$item->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus tugas ini?')">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                            <a href="{{ route('guru.tugas.qrcode',$item->id) }}"
                                class="btn btn-outline-dark btn-sm">

                                    <i class="bi bi-qr-code"></i>

                            </a>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6"
                            class="text-center py-5 text-muted">

                            <i class="bi bi-journal-x fs-1 d-block mb-2"></i>

                            Belum ada tugas yang dibuat.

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