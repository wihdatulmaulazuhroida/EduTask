@extends('admin.layout')

@section('content')

<h3 class="mb-4">Edit Siswa</h3>

<form action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama</label>
        <input type="text"
               name="name"
               class="form-control"
               value="{{ $siswa->name }}">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email"
               name="email"
               class="form-control"
               value="{{ $siswa->email }}">
    </div>

    <div class="mb-3">
        <label>Kelas</label>

        <select name="kelas_id" class="form-select">

            @foreach($kelas as $item)

                <option value="{{ $item->id }}"
                    {{ $siswa->kelas_id == $item->id ? 'selected' : '' }}>

                    {{ $item->nama_kelas }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">
        <label>Nomor Absen</label>
        <input type="number"
               name="nomor_absen"
               class="form-control"
               value="{{ $siswa->nomor_absen }}">
    </div>

    <button class="btn btn-primary">
        Simpan
    </button>

    <a href="{{ route('admin.siswa.show', $siswa->kelas_id) }}"
        class="btn btn-secondary">

        Batal

    </a>

</form>

@endsection