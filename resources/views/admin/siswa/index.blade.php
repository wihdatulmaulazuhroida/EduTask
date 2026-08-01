@extends('admin.layout')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold mb-0">

            Kelola Siswa

        </h2>

        <a href="{{ route('admin.siswa.create') }}"
           class="btn btn-primary">

            <i class="bi bi-plus-circle me-1"></i>

            Tambah

        </a>

    </div>

    {{-- Card Kelas --}}
    <div class="row g-4">

        @foreach($kelas as $item)

        <div class="col-lg-4 col-md-6">

            <a href="{{ route('admin.siswa.show',$item->id) }}"
               class="text-decoration-none">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>

                                <h5 class="fw-bold text-dark mb-1">

                                    {{ $item->nama_kelas }}

                                </h5>

                                <small class="text-muted">

                                    Daftar Siswa

                                </small>

                            </div>

                            <i class="bi bi-mortarboard-fill text-primary fs-2"></i>

                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-end">

                            <div>

                                <h2 class="fw-bold text-primary mb-0">

                                    {{ $item->jumlah_siswa }}

                                </h2>

                                <small class="text-muted">

                                    Total Siswa

                                </small>

                            </div>

                            @if($item->pending > 0)

                                <span class="badge bg-danger rounded-pill px-3 py-2">

                                    {{ $item->pending }} Pending

                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            </a>

        </div>

        @endforeach

    </div>

</div>

@endsection