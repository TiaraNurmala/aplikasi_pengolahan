@extends('layouts.master')
@section('content')
<div class="container">
    <h2>Tambah Data Penaksir</h2>

    {{-- Error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('penaksir.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Penaksir</label>
            <input type="text" name="nama_penaksir" class="form-control" placeholder="Masukkan nama penaksir">
        </div>

        <div class="mb-3">
            <label>Tanggal Penaksir</label>
            <input type="date" name="tanggal_penaksir" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('penaksir.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection