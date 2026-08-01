@extends('guru.layout')

@section('content')

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header">
            <h4>Edit Tugas</h4>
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

            <form action="{{ route('tugas.update',$tugas->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label>Kelas</label>

                    <select
                        name="kelas_id"
                        class="form-select"
                        required>

                        @foreach($kelas as $item)

                            <option
                                value="{{ $item->id }}"
                                {{ $tugas->kelas_id == $item->id ? 'selected' : '' }}>

                                {{ $item->nama_kelas }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-3">

                    <label>Judul</label>

                    <input
                        type="text"
                        name="judul"
                        class="form-control"
                        value="{{ old('judul',$tugas->judul) }}"
                        required>

                </div>

                <div class="mb-3">

                    <label>Deskripsi</label>

                    <textarea
                        name="deskripsi"
                        class="form-control"
                        rows="5"
                        required>{{ old('deskripsi',$tugas->deskripsi) }}</textarea>

                </div>

                <div class="mb-3">

                    <label>Jenis Tugas</label>

                    <select
                        name="jenis_tugas"
                        class="form-select">

                        <option
                            value="essay"
                            {{ $tugas->jenis_tugas=='essay'?'selected':'' }}>

                            Essay

                        </option>

                        <option
                            value="upload"
                            {{ $tugas->jenis_tugas=='upload'?'selected':'' }}>

                            Upload File

                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Deadline</label>

                    <input
                        type="datetime-local"
                        name="deadline"
                        class="form-control"
                        value="{{ \Carbon\Carbon::parse($tugas->deadline)->format('Y-m-d\TH:i') }}">

                </div>

                <button class="btn btn-primary">

                    Update

                </button>

                <a href="{{ route('tugas.index') }}"
                   class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

@endsection