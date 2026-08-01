@extends('siswa.layout')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">

                Dashboard Siswa

            </h2>

            <p class="text-muted mb-0">

                Ringkasan tugas yang harus kamu selesaikan.

            </p>

        </div>

        <a href="{{ route('siswa.tugas.index') }}" class="btn btn-primary">

            <i class="bi bi-journal-text me-1"></i>

            Lihat Tugas

        </a>

    </div>

    {{-- Statistik --}}
    <div class="row g-4">

        <div class="col-lg-3 col-md-6">

            <div class="card bg-primary text-white border-0 shadow h-100">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-white-50">
                            Tugas Aktif
                        </small>

                        <h2 class="fw-bold mt-2 mb-0">

                            {{ $tugasAktif }}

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
                            Sudah Dikerjakan
                        </small>

                        <h2 class="fw-bold mt-2 mb-0">

                            {{ $sudahDikerjakan }}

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
                            Belum Dikerjakan
                        </small>

                        <h2 class="fw-bold mt-2 mb-0">

                            {{ $belumDikerjakan }}

                        </h2>

                    </div>

                    <i class="bi bi-exclamation-circle-fill fs-1 opacity-50"></i>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card bg-warning border-0 shadow h-100">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-dark opacity-75">
                            Sudah Dinilai
                        </small>

                        <h2 class="fw-bold mt-2 mb-0">

                            {{ $sudahDinilai }}

                        </h2>

                    </div>

                    <i class="bi bi-award-fill fs-1 text-dark opacity-50"></i>

                </div>

            </div>

        </div>

    </div>

    {{-- Informasi --}}
    <div class="card border-0 shadow-sm mt-5">

        <div class="card-body text-center py-5">

            <i class="bi bi-journal-check display-3 text-primary"></i>

            <h4 class="fw-bold mt-3">

                Selamat Datang!

            </h4>

            <p class="text-muted mb-4">

                Semua tugas dari guru akan muncul pada menu <strong>Tugas</strong>.
                Di sana kamu bisa melihat detail tugas, mengumpulkan jawaban,
                serta mengecek nilai setelah diperiksa guru.

            </p>

            <a href="{{ route('siswa.tugas.index') }}" class="btn btn-primary">

                <i class="bi bi-arrow-right-circle me-1"></i>

                Buka Menu Tugas

            </a>

        </div>

    </div>

</div>

@endsection