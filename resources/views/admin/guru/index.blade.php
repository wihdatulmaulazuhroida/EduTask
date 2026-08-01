@extends('admin.layout')

@section('content')

<div class="card shadow-sm">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h3 class="mb-0">

                Kelola Guru

            </h3>

            <a href="{{ route('admin.guru.create') }}"
               class="btn btn-primary">

                <i class="bi bi-plus-circle"></i>

                Tambah

            </a>

        </div>

        <form method="GET" class="mb-3">

            <div class="input-group">

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama, email atau kode guru..."
                    value="{{ request('search') }}">

                <button class="btn btn-primary">

                    <i class="bi bi-search"></i>

                </button>

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th width="120">

                            Kode Guru

                        </th>

                        <th>

                            Nama

                        </th>

                        <th width="260">

                            Email

                        </th>

                        <th width="140" class="text-center">

                            Aksi

                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($guru as $item)

                    <tr>

                        <td>

                            {{ $item->kode_guru }}

                        </td>

                        <td>

                            {{ $item->name }}

                        </td>

                        <td>

                            {{ $item->email }}

                        </td>

                        <td class="text-center">

                            <a href="{{ route('admin.guru.edit',$item->id) }}"
                               class="btn btn-warning btn-sm">

                                <i class="bi bi-pencil-square"></i>

                            </a>

                            <form
                                action="{{ route('admin.guru.delete',$item->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Yakin ingin menghapus guru ini?')"
                                    class="btn btn-danger btn-sm">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="4" class="text-center">

                            Belum ada data guru.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($guru->total())

        <div class="d-flex justify-content-between align-items-center mt-3">

            <small class="text-muted">

                Menampilkan

                {{ $guru->firstItem() }}

                -

                {{ $guru->lastItem() }}

                dari

                {{ $guru->total() }}

                guru

            </small>

            @if($guru->lastPage()>1)

                {{ $guru->links('pagination::bootstrap-5') }}

            @endif

        </div>

        @endif

    </div>

</div>

@endsection