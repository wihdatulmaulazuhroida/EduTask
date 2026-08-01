@extends('admin.layout')

@section('content')

<h2>{{ $kelas->nama_kelas }}</h2>

{{-- Siswa Pending --}}
@if($pending->count())

<div class="alert alert-warning">
    <b>Menunggu Persetujuan</b>
</div>

<table class="table table-bordered">

    <thead>
        <tr>
            <th width="100">Absen</th>
            <th>Nama</th>
            <th width="120" class="text-center">Aksi</th>
        </tr>
    </thead>

    <tbody>

        @foreach($pending as $item)

        <tr>

            <td>{{ $item->nomor_absen }}</td>

            <td>{{ $item->name }}</td>

            <td class="text-center">

                <form action="{{ route('admin.siswa.approve',$item->id) }}"
                      method="POST">

                    @csrf

                    <button class="btn btn-success btn-sm">
                        Approve
                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

@endif

<hr>

<div class="d-flex justify-content-between align-items-center mb-3">

    <h4 class="mb-0">
        Daftar Siswa
    </h4>

    <form method="GET" style="width:350px;">

        <div class="input-group">

            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Cari nama, email, atau nomor absen..."
                value="{{ request('search') }}">

            <button class="btn btn-primary">

                <i class="bi bi-search"></i>

            </button>

        </div>

    </form>

</div>

<table class="table table-striped table-bordered">

    <thead>

        <tr>

            <th width="90">Absen</th>

            <th>Nama</th>

            <th width="250">Email</th>

            <th width="120" class="text-center">Aksi</th>

        </tr>

    </thead>

    <tbody>

        @forelse($aktif as $item)

        <tr>

            <td>{{ $item->nomor_absen }}</td>

            <td>{{ $item->name }}</td>

            <td>{{ $item->email }}</td>

            <td class="text-center">

                <a href="{{ route('admin.siswa.edit',$item->id) }}"
                   class="btn btn-warning btn-sm">

                    <i class="bi bi-pencil-square"></i>

                </a>

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="4" class="text-center text-muted">

                Tidak ada data siswa.

            </td>

        </tr>

        @endforelse

    </tbody>

</table>

<div class="d-flex justify-content-between align-items-center">

    <small class="text-muted">

        Menampilkan {{ $aktif->firstItem() ?? 0 }}
        -
        {{ $aktif->lastItem() ?? 0 }}
        dari
        {{ $aktif->total() }}
        siswa

    </small>

    {{ $aktif->onEachSide(1)->links('vendor.pagination.custom') }}

</div>

@endsection