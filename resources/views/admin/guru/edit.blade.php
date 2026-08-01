@extends('admin.layout')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">

        <h4>

            Edit Guru

        </h4>

    </div>

    <div class="card-body">

        <form
            action="{{ route('admin.guru.update',$guru->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Nama</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ $guru->name }}"
                    required>

            </div>

            <div class="mb-3">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ $guru->email }}"
                    required>

            </div>

            <div class="mb-3">

                <label>Kode Guru</label>

                <input
                    type="text"
                    name="kode_guru"
                    class="form-control"
                    value="{{ $guru->kode_guru }}"
                    required>

            </div>

            <div class="mb-3">

                <label>Password Baru (Opsional)</label>

                <input
                    type="password"
                    name="password"
                    class="form-control">

                <small class="text-muted">

                    Kosongkan jika tidak ingin mengganti password.

                </small>

            </div>

            <button class="btn btn-success">

                Simpan Perubahan

            </button>

            <a href="{{ route('admin.guru') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection