@extends('guru.layout')

@section('content')

<div class="container">

    <div class="card shadow-sm">

        <div class="card-header">

            <h4 class="mb-0">

                QR Code Tugas

            </h4>

        </div>

        <div class="card-body text-center">

            <h3>

                {{ $tugas->judul }}

            </h3>

            <br>

            {!! QrCode::size(250)->generate(route('siswa.tugas.show',$tugas->id)) !!}

            <br><br>

            <p class="text-muted">

                Scan QR ini untuk membuka tugas.

            </p>

            <div class="alert alert-light border">

                {{ route('siswa.tugas.show',$tugas->id) }}

            </div>

            <a href="{{ route('tugas.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </div>

</div>

@endsection