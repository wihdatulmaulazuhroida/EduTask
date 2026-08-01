@extends('guru.layout')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-header">

            Edit Soal

        </div>

        <div class="card-body">

            <form action="{{ route('guru.soal.update',$soal->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label">

                        Pertanyaan

                    </label>

                    <textarea
                        name="pertanyaan"
                        rows="5"
                        class="form-control"
                        required>{{ $soal->pertanyaan }}</textarea>

                </div>

                <button class="btn btn-primary">

                    Simpan

                </button>

                <a href="{{ route('guru.soal.index',$soal->tugas_id) }}"
                   class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

@endsection