@extends('siswa.layout')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">
                {{ $tugas->judul }}
            </h2>

            <p class="text-muted mb-0">
                Detail Tugas
            </p>

        </div>

        <a href="{{ route('siswa.tugas.index') }}"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>

    {{-- Informasi Tugas --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header fw-bold">
            Informasi Tugas
        </div>

        <div class="card-body">

            <table class="table">

                <tr>
                    <th width="200">Guru</th>
                    <td>{{ $tugas->guru->name }}</td>
                </tr>

                <tr>
                    <th>Jenis</th>
                    <td>

                        @if($tugas->jenis_tugas == 'essay')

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
                    <th>Deadline</th>
                    <td>
                        {{ \Carbon\Carbon::parse($tugas->deadline)->format('d F Y') }}
                    </td>
                </tr>

                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $tugas->deskripsi }}</td>
                </tr>

            </table>

        </div>

    </div>

    {{-- ================= ESSAY ================= --}}
    @if($tugas->jenis_tugas == 'essay')

        @if($pengumpulan)

            <div class="alert alert-success shadow-sm">

                <h5>

                    <i class="bi bi-check-circle-fill"></i>

                    Jawaban sudah dikirim

                </h5>

                <p class="mb-0">

                    Dikumpulkan pada

                    <strong>

                        {{ \Carbon\Carbon::parse($pengumpulan->submitted_at)->format('d M Y H:i') }}

                    </strong>

                </p>

            </div>

        @else

            <div class="card shadow-sm">

                <div class="card-header fw-bold">

                    Jawab Soal Essay

                </div>

                <div class="card-body">

                    <form action="{{ route('siswa.tugas.essay',$tugas->id) }}"
                          method="POST">

                        @csrf

                        @foreach($tugas->soal as $index => $soal)

                            <div class="mb-4">

                                <label class="fw-semibold">

                                    {{ $index + 1 }}.

                                    {{ $soal->pertanyaan }}

                                </label>

                                <textarea
                                    name="jawaban[{{ $soal->id }}]"
                                    rows="4"
                                    class="form-control mt-2"
                                    required></textarea>

                            </div>

                        @endforeach

                        <button class="btn btn-primary">

                            <i class="bi bi-send"></i>

                            Kirim Jawaban

                        </button>

                    </form>

                </div>

            </div>

        @endif

    @else

    {{-- ================= UPLOAD FILE ================= --}}

        @if($pengumpulan)

            <div class="card shadow-sm">

                <div class="card-header bg-success text-white fw-bold">

                    Tugas Berhasil Dikumpulkan

                </div>

                <div class="card-body">

                    <div class="alert alert-success">

                        <i class="bi bi-check-circle-fill me-2"></i>

                        Tugas sudah berhasil dikumpulkan.

                    </div>

                    <table class="table">

                        <tr>

                            <th width="200">

                                Status

                            </th>

                            <td>

                                <span class="badge bg-success">

                                    Sudah Mengumpulkan

                                </span>

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Waktu Pengumpulan

                            </th>

                            <td>

                                {{ \Carbon\Carbon::parse($pengumpulan->submitted_at)->format('d F Y H:i') }}

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Nilai

                            </th>

                            <td>

                                {{ $pengumpulan->nilai ?? '-' }}

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Komentar Guru

                            </th>

                            <td>

                                {{ $pengumpulan->komentar ?? '-' }}

                            </td>

                        </tr>

                    </table>

                    <a href="{{ asset('upload/tugas/'.$pengumpulan->foto) }}"
                       target="_blank"
                       class="btn btn-primary">

                        <i class="bi bi-eye"></i>

                        Lihat File

                    </a>

                </div>

            </div>

        @else

            <div class="card shadow-sm">

                <div class="card-header fw-bold">

                    Upload Tugas

                </div>

                <div class="card-body">

                    <form action="{{ route('siswa.tugas.upload',$tugas->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">

                                Pilih File

                            </label>

                            <input
                                type="file"
                                name="foto"
                                class="form-control"
                                required>

                        </div>

                        <button class="btn btn-success">

                            <i class="bi bi-upload"></i>

                            Upload Tugas

                        </button>

                    </form>

                </div>

            </div>

        @endif

    @endif

</div>

@endsection