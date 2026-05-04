@extends('layouts.master')
@section('content')
<div class="container">

    <h2>Data SKKP</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    <a href="{{ route('skkp.create') }}" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i>Tambah SKKP
    </a>


    <form method="GET" action="{{ route('skkp.index') }}" class="mb-3">
        <div class="input-group">

            <input type="text" name="search" class="form-control"
                placeholder="Cari nomor / nama / tanggal..."
                value="{{ request('search') }}">

            <button type="submit" class="btn btn-primary">
            <i class="ti ti-search"></i>  Cari
            </button>

        </div>
    </form>


    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor SKKP</th>
                <th>Nama Wajib Pajak</th>
                <th>Tanggal</th>
                <th>Penaksir</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($skkp as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nomor_skkp }}</td>
                <td>{{ $item->nama_wajib_pajak }}</td>
                <td>{{ $item->tanggal_skkp }}</td>
                <td>
                    {{ $item->penaksir->nama_penaksir ?? '-' }}
                </td>

                <td>
                    <a href="{{ route('skkp.edit', $item->id_skkp) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Edit
                    </a>

                    <form action="{{ route('skkp.destroy', $item->id_skkp) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            onclick="return confirm('Yakin hapus data?')"
                            class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">
                    Data tidak ditemukan
                </td>
            </tr>
            @endforelse
        </tbody>

    </table>

</div>
@endsection
