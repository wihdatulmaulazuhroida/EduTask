@extends('layouts.app')

@section('content')

<div class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header">

                    <h3>Register Siswa</h3>

                </div>

                <div class="card-body">

                    {{-- Tampilkan Error Validasi --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="/register" method="POST">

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
                            <label>Kelas</label>

                            <select
                                name="kelas_id"
                                class="form-select"
                                required>

                                <option value="">-- Pilih Kelas --</option>

                                @foreach($kelas as $item)

                                    <option
                                        value="{{ $item->id }}"
                                        {{ old('kelas_id') == $item->id ? 'selected' : '' }}>

                                        {{ $item->nama_kelas }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="mb-3">
                            <label>Nomor Absen</label>

                            <input
                                type="number"
                                name="nomor_absen"
                                class="form-control"
                                value="{{ old('nomor_absen') }}"
                                min="1"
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

                        <button class="btn btn-success w-100">
                            Register
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection