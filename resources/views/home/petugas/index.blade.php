@extends('layouts.master')
@section('content')
<div class="container">
    <h2>Data Petugas</h2>
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('petugas.create') }}" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i>Tambah Petugas
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Petugas</th>
                <th>Username</th>
                <th>Username</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($petugas as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama_petugas }}</td>
                <td>{{ $item->username }}</td>
                <td>{{ $item->role }}</td>
                <td>
                    <a href="{{ route('petugas.edit', $item->id_petugas) }}" class="btn btn-warning btn-sm">  <i class="fas fa-edit"></i> Edit</a>

                    <form action="{{ route('petugas.destroy', $item->id_petugas) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin hapus data?')" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
