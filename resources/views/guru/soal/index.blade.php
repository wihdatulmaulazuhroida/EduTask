@extends('guru.layout')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                Kelola Soal Essay
            </h2>

            <p class="text-muted mb-0">
                Tugas : <strong>{{ $tugas->judul }}</strong>
            </p>

        </div>

        <div>

            <a href="{{ route('guru.soal.preview', $tugas->id) }}"
                class="btn btn-outline-primary">

                <i class="bi bi-eye"></i>

                Preview

            </a>

            <a href="{{ route('tugas.index') }}"
                class="btn btn-success">

                <i class="bi bi-check-circle"></i>

                Selesai

            </a>

        </div>

    </div>

    {{-- Form Tambah Soal --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header fw-bold">

            Tambah Soal

        </div>

        <div class="card-body">

            <form action="{{ route('guru.soal.store',$tugas->id) }}" method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">

                        Pertanyaan

                    </label>

                    <textarea
                        name="pertanyaan"
                        class="form-control"
                        rows="4"
                        placeholder="Masukkan pertanyaan..."
                        required></textarea>

                </div>

                <button class="btn btn-primary">

                    <i class="bi bi-plus-circle"></i>

                    Tambah Soal

                </button>

            </form>

        </div>

    </div>

    {{-- Daftar Soal --}}
    <div class="card shadow-sm">

        <div class="card-header d-flex justify-content-between">

            <span class="fw-bold">

                Daftar Soal

            </span>

            <span class="badge bg-primary">

                {{ $soal->count() }} Soal

            </span>

        </div>

        <div class="card-body p-0">

            @if($soal->count())

                @foreach($soal as $item)

                    <div class="border-bottom p-3">

                        <div class="d-flex justify-content-between">

                            <div>

                                <h6 class="fw-bold">

                                    Soal {{ $item->urutan }}

                                </h6>

                                <p class="mb-0">

                                    {{ $item->pertanyaan }}

                                </p>

                            </div>

                            <div>

                                <a href="{{ route('guru.soal.edit',$item->id) }}"
                                    class="btn btn-warning btn-sm">

                                    <i class="bi bi-pencil"></i>

                                    Edit

                                </a>

                                <form
                                    action="{{ route('guru.soal.destroy',$item->id) }}"
                                    method="POST"
                                    class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus soal?')">

                                        <i class="bi bi-trash"></i>

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                @endforeach

            @else

                <div class="text-center py-5">

                    <i class="bi bi-journal-x fs-1 text-secondary"></i>

                    <h5 class="mt-3">

                        Belum ada soal

                    </h5>

                    <p class="text-muted">

                        Tambahkan soal pertama untuk tugas ini.

                    </p>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection