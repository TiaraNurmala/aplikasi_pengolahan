@extends('layouts.master')
@section('content')
<div class="container">
    <h2>Edit Data Petugas</h2>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('petugas.update', $petugas->id_petugas) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Petugas</label>
            <input type="text" name="nama_petugas" class="form-control" value="{{ $petugas->nama_petugas }}">
        </div>

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="{{ $petugas->username }}">
        </div>

        <div class="mb-3">
            <label>Password (Kosongkan jika tidak diubah)</label>
            <input type="password" name="password" class="form-control">
        </div>

        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control">
                <option value="arsip" {{ $petugas->role == 'arsip' ? 'selected' : '' }}>Arsip</option>
                <option value="scan" {{ $petugas->role == 'scan' ? 'selected' : '' }}>Scan</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('petugas.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection