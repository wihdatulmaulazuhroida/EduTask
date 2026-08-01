@extends('admin.layout')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold mb-0">

            Dashboard Admin

        </h2>

    </div>

    {{-- Statistik --}}
    <div class="row g-4">

        {{-- Guru --}}
        <div class="col-lg-4 col-md-6">

            <div class="card bg-primary text-white border-0 shadow h-100">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-white-50">

                            Total Guru

                        </small>

                        <h2 class="fw-bold mt-2 mb-0">

                            {{ $jumlahGuru }}

                        </h2>

                    </div>

                    <i class="bi bi-person-badge-fill fs-1 opacity-50"></i>

                </div>

            </div>

        </div>

        {{-- Siswa --}}
        <div class="col-lg-4 col-md-6">

            <div class="card bg-success text-white border-0 shadow h-100">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-white-50">

                            Total Siswa

                        </small>

                        <h2 class="fw-bold mt-2 mb-0">

                            {{ $jumlahSiswa }}

                        </h2>

                    </div>

                    <div class="text-end">

                        <i class="bi bi-people-fill fs-1 opacity-50"></i>

                        @if($pending > 0)

                            <div class="mt-2">

                                <span class="badge bg-danger">

                                    {{ $pending }} Pending

                                </span>

                            </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>

        {{-- Admin --}}
        <div class="col-lg-4 col-md-6">

            <div class="card bg-warning border-0 shadow h-100">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-dark opacity-75">

                            Total Admin

                        </small>

                        <h2 class="fw-bold mt-2 mb-0">

                            {{ $jumlahAdmin }}

                        </h2>

                    </div>

                    <i class="bi bi-shield-lock-fill fs-1 text-dark opacity-50"></i>

                </div>

            </div>

        </div>

    </div>
    <div class="row mt-4">

    {{-- Grafik Distribusi Siswa --}}
<div class="col-lg-8">

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body">

            <h5 class="fw-bold mb-4">

                Distribusi Siswa per Kelas

            </h5>

            <div class="d-flex justify-content-center">

                <div style="width: 420px; height: 320px;">

                    <canvas id="kelasChart"></canvas>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

const ctx = document.getElementById('kelasChart');

new Chart(ctx, {

    type: 'doughnut',

    data: {

        labels: [

            @foreach($kelas as $item)
                "{{ $item->nama_kelas }}",
            @endforeach

        ],

        datasets: [{

            data: [

                @foreach($kelas as $item)
                    {{ $item->jumlah_siswa }},
                @endforeach

            ],

            backgroundColor: [

                '#0d6efd',
                '#198754',
                '#ffc107'

            ],

            borderWidth: 0,

            hoverOffset: 8

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        cutout: '65%',

        plugins: {

            legend: {

                position: 'bottom',

                labels: {

                    usePointStyle: true,
                    padding: 20

                }

            },

            tooltip: {

                callbacks: {

                    label: function(context) {

                        return context.label + ' : ' + context.parsed + ' siswa';

                    }

                }

            }

        }

    }

});

</script>

    {{-- Pending --}}
    <div class="col-lg-4">

        <div class="card border-0 shadow-sm rounded-4 h-100">

            <div class="card-body">

                <h5 class="fw-bold mb-4">

                    Pending Approval

                </h5>

                <div class="text-center py-4">

                    <h1 class="display-4 fw-bold text-danger">

                        {{ $pending }}

                    </h1>

                    <p class="text-muted">

                        Siswa menunggu persetujuan

                    </p>

                    <a href="{{ route('admin.siswa') }}"
                       class="btn btn-danger">

                        Lihat Data

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>
    
@endsection