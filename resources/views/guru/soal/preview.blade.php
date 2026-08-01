@extends('guru.layout')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">

                Preview Tugas

            </h2>

            <p class="text-muted mb-0">

                Tampilan yang akan dilihat siswa.

            </p>

        </div>

        <div>

            <a href="{{ route('guru.soal.index',$tugas->id) }}"
               class="btn btn-secondary">

                <i class="bi bi-arrow-left"></i>

                Kembali

            </a>

        </div>

    </div>

    {{-- Informasi --}}
    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <h3 class="fw-bold">

                {{ $tugas->judul }}

            </h3>

            <hr>

            <table class="table table-borderless">

                <tr>

                    <th width="140">Guru</th>

                    <td>{{ $tugas->guru->name }}</td>

                </tr>

                <tr>

                    <th>Kelas</th>

                    <td>{{ $tugas->kelas->nama_kelas }}</td>

                </tr>

                <tr>

                    <th>Deadline</th>

                    <td>{{ \Carbon\Carbon::parse($tugas->deadline)->format('d M Y H:i') }}</td>

                </tr>

            </table>

            <div class="alert alert-info">

                {{ $tugas->deskripsi }}

            </div>

        </div>

    </div>

    {{-- Soal --}}
    @foreach($soal as $item)

    <div class="card shadow-sm mb-3">

        <div class="card-body">

            <h5 class="fw-bold">

                Soal {{ $item->urutan }}

            </h5>

            <p>

                {{ $item->pertanyaan }}

            </p>

            <label class="form-label">

                Jawaban Siswa

            </label>

            <textarea
                class="form-control"
                rows="5"
                placeholder="Jawaban siswa akan muncul di sini..."
                disabled></textarea>

        </div>

    </div>

    @endforeach

    @if($soal->count()==0)

    <div class="alert alert-warning text-center">

        Belum ada soal yang dibuat.

    </div>

    @endif

    <div class="text-end mt-4">

        <a href="{{ route('guru.soal.index',$tugas->id) }}"
           class="btn btn-secondary">

            Kembali Edit

        </a>

        <a href="{{ route('tugas.index') }}"
           class="btn btn-success">

            <i class="bi bi-check-circle"></i>

            Selesai

        </a>

    </div>

</div>

@endsection