@extends('admin.layout')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">

        <h4>Tambah Guru</h4>

    </div>

    <div class="card-body">

        @if ($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

        @endif

        <form action="{{ route('admin.guru.store') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label>Nama</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    required>

            </div>

            <div class="mb-3">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    required>

            </div>

            <div class="mb-3">

                <label>Kode Guru</label>

                <input
                    type="text"
                    name="kode_guru"
                    class="form-control"
                    value="{{ old('kode_guru') }}"
                    required>

            </div>

            <div class="mb-3">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required>

            </div>

            <div class="mb-3">

                <label>Konfirmasi Password</label>

                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    required>

            </div>

            <button class="btn btn-success">

                Simpan

            </button>

            <a href="{{ route('admin.guru') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection