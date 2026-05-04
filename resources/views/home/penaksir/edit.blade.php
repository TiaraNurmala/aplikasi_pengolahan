@extends('layouts.master')
@section('content')
<div class="container">
    <h2>Edit Data Penaksir</h2>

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

    <form action="{{ route('penaksir.update', $penaksir->id_penaksir) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Penaksir</label>
            <input type="text" name="nama_penaksir" class="form-control"
                value="{{ $penaksir->nama_penaksir }}">
        </div>

        <div class="mb-3">
            <label>Tanggal Penaksir</label>
            <input type="date" name="tanggal_penaksir" class="form-control"
                value="{{ $penaksir->tanggal_penaksir }}">
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('penaksir.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection