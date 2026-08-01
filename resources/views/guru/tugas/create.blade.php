@extends('guru.layout')

@section('content')

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header">

            <h4>Buat Tugas</h4>

        </div>

        <div class="card-body">

            <form action="{{ route('tugas.store') }}" method="POST">

                @csrf

                <div class="mb-3">

                    <label>Kelas</label>

                    <select
                        name="kelas_id"
                        class="form-select">

                        @foreach($kelas as $item)

                            <option value="{{ $item->id }}">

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
                        class="form-control">

                </div>

                <div class="mb-3">

                    <label>Deskripsi</label>

                    <textarea
                        name="deskripsi"
                        rows="5"
                        class="form-control"></textarea>

                </div>

                <div class="mb-3">

                    <label>Jenis Tugas</label>

                    <select
                        name="jenis_tugas"
                        class="form-select">

                        <option value="essay">

                            Essay

                        </option>

                        <option value="upload">

                            Upload File

                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Deadline</label>

                    <input
                        type="datetime-local"
                        name="deadline"
                        class="form-control">

                </div>

                <button class="btn btn-success">

                    Simpan

                </button>

                <a
                    href="{{ route('tugas.index') }}"
                    class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

@endsection