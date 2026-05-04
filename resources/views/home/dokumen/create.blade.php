@extends('layouts.master')

@section('content')
<div class="container">
    <h2>Tambah Dokumen</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Nama Dokumen -->
        <div class="mb-3">
            <label>Nama Dokumen</label>
            <input type="text" name="nama_dokumen" class="form-control" required>
        </div>

        <!-- PILIH SKKP -->
        <div class="mb-3">
            <label>Pilih SKKP</label>
            <select name="id_skkp" class="form-control" required>
                <option value="">-- Pilih SKKP --</option>
                @foreach($skkp as $s)
                    <option value="{{ $s->id_skkp }}">
                        {{ $s->nomor_skkp }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Upload File -->
        <div class="mb-3">
            <label>Upload File</label>
            <input type="file" name="file" class="form-control" required>
        </div>

        <!-- Tombol -->
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('dokumen.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection