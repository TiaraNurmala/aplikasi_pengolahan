@extends('layouts.master')
@section('content')
<div class="container">
    <h2>Data SKKP</h2>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- FORM PENCARIAN --}}
    <form method="GET" action="{{ route('skkp.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control"
                placeholder="Cari nomor / nama penaksir / tanggal..."
                value="{{ request('search') }}">

            <button type="submit" class="btn btn-primary">
                Cari
            </button>
        </div>
    </form>

    {{-- Tombol tambah --}}
    <a href="{{ route('skkp.create') }}" class="btn btn-primary mb-3">
        Tambah SKKP
    </a>

    {{-- Tabel --}}
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor SKKP</th>
                <th>Nama Penaksir</th>
                <th>Tanggal SKKP</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($skkp as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nomor_skkp }}</td>
                <td>{{ $item->nama_penaksir }}</td>
                <td>{{ $item->tanggal_skkp }}</td>

                <td>
                    <a href="{{ route('skkp.edit', $item->id_skkp) }}" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('skkp.destroy', $item->id_skkp) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin hapus data?')" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash"></i>Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection