@extends('layouts.master')
@section('content')
<div class="container">
    <h2>Data Penaksir</h2>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tombol tambah --}}
    <a href="{{ route('penaksir.create') }}" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i>Tambah Penaksir
    </a>

    {{-- Tabel --}}
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Penaksir</th>
                <th>Tanggal Penaksir</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penaksir as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama_penaksir }}</td>
                <td>{{ $item->tanggal_penaksir }}</td>
                <td>
                    <a href="{{ route('penaksir.edit', $item->id_penaksir) }}" class="btn btn-warning btn-sm">  <i class="fas fa-edit"></i> Edit</a>

                    <form action="{{ route('penaksir.destroy', $item->id_penaksir) }}" method="POST" style="display:inline;">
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