@extends('guru.layout')

@section('content')

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header">

            <h4>Detail Tugas</h4>

        </div>

        <div class="card-body">

            <table class="table">

                <tr>

                    <th width="180">Judul</th>

                    <td>{{ $tugas->judul }}</td>

                </tr>

                <tr>

                    <th>Kelas</th>

                    <td>{{ $tugas->kelas->nama_kelas }}</td>

                </tr>

                <tr>

                    <th>Jenis</th>

                    <td>{{ ucfirst($tugas->jenis_tugas) }}</td>

                </tr>

                <tr>

                    <th>Deadline</th>

                    <td>{{ $tugas->deadline }}</td>

                </tr>

                <tr>

                    <th>Deskripsi</th>

                    <td>

                        {!! nl2br(e($tugas->deskripsi)) !!}

                    </td>

                </tr>

            </table>

            <a
                href="{{ route('tugas.edit',$tugas->id) }}"
                class="btn btn-warning">

                Edit

            </a>

            <a
                href="{{ route('tugas.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </div>

</div>

@endsection