@extends('guru.layout')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">

                Detail Pengumpulan

            </h2>

            <p class="text-muted">

                Hasil pengerjaan siswa

            </p>

        </div>

        <a href="{{ route('guru.pengumpulan.semua') }}"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>

    {{-- Informasi --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header fw-bold">

            Informasi

        </div>

        <div class="card-body">

            <table class="table">

                <tr>

                    <th width="200">Nama Siswa</th>

                    <td>{{ $pengumpulan->siswa->name }}</td>

                </tr>

                <tr>

                    <th>Tugas</th>

                    <td>{{ $pengumpulan->tugas->judul }}</td>

                </tr>

                <tr>

                    <th>Jenis</th>

                    <td>

                        @if($pengumpulan->tugas->jenis_tugas == 'essay')

                            <span class="badge bg-primary">

                                Essay

                            </span>

                        @else

                            <span class="badge bg-success">

                                Upload File

                            </span>

                        @endif

                    </td>

                </tr>

                <tr>

                    <th>Tanggal Kumpul</th>

                    <td>

                        {{ \Carbon\Carbon::parse($pengumpulan->submitted_at)->format('d F Y H:i') }}

                    </td>

                </tr>

            </table>

        </div>

    </div>

    {{-- ESSAY --}}
    @if($pengumpulan->tugas->jenis_tugas == 'essay')

    <div class="card shadow-sm mb-4">

        <div class="card-header fw-bold">

            Jawaban Essay

        </div>

        <div class="card-body">

            @foreach($pengumpulan->jawabanEssay as $jawaban)

                <div class="mb-4">

                    <label class="fw-bold">

                        {{ $jawaban->soal->urutan }}.
                        {{ $jawaban->soal->pertanyaan }}

                    </label>

                    <div class="border rounded p-3 bg-light mt-2">

                        {{ $jawaban->jawaban }}

                    </div>

                </div>

            @endforeach

        </div>

    </div>

    @else

    {{-- Upload File --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header fw-bold">

            File Tugas

        </div>

        <div class="card-body">

            @if($pengumpulan->foto)

                <img src="{{ asset('upload/tugas/'.$pengumpulan->foto) }}"
                     class="img-fluid rounded mb-3"
                     style="max-width:500px;">

                <br>

                <a href="{{ asset('upload/tugas/'.$pengumpulan->foto) }}"
                   target="_blank"
                   class="btn btn-primary">

                    <i class="bi bi-download"></i>

                    Lihat File

                </a>

            @else

                <div class="alert alert-warning">

                    File tidak ditemukan.

                </div>

            @endif

        </div>

    </div>

    @endif

    {{-- Penilaian --}}
    <div class="card shadow-sm">

        <div class="card-header fw-bold">

            Penilaian

        </div>

        <div class="card-body">

            <form action="{{ route('guru.pengumpulan.nilai',$pengumpulan->id) }}"
                  method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">

                        Nilai

                    </label>

                    <input type="number"
                           name="nilai"
                           class="form-control"
                           min="0"
                           max="100"
                           value="{{ $pengumpulan->nilai }}">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Komentar

                    </label>

                    <textarea name="komentar"
                              rows="4"
                              class="form-control">{{ $pengumpulan->komentar }}</textarea>

                </div>

                <button class="btn btn-success">

                    <i class="bi bi-check-circle"></i>

                    Simpan Nilai

                </button>

            </form>

        </div>

    </div>

</div>

@endsection