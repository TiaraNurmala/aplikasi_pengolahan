@extends('layouts.master')

@section('content')
<div class="container">
    <h2>Edit Dokumen</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('dokumen.update', $dokumen->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Nama Dokumen -->
        <div class="mb-3">
            <label>Nama Dokumen</label>
            <input type="text" name="nama_dokumen" class="form-control" 
                   value="{{ $dokumen->nama_dokumen }}" required>
        </div>

        <!-- PILIH SKKP -->
        <div class="mb-3">
            <label>Pilih SKKP</label>
            <select name="id_skkp" class="form-control">
                @foreach($skkp as $s)
                    <option value="{{ $s->id_skkp }}"
                        {{ $dokumen->id_skkp == $s->id_skkp ? 'selected' : '' }}>
                        {{ $s->nomor_skkp }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- File Lama -->
        <div class="mb-3">
            <label>File Saat Ini</label><br>
            <a href="{{ asset('uploads/' . $dokumen->file) }}" target="_blank">
                {{ $dokumen->file }}
            </a>
        </div>

        <!-- Upload File Baru -->
        <div class="mb-3">
            <label>Upload File Baru (Opsional)</label>
            <input type="file" name="file" class="form-control">
        </div>

        <!-- Tombol -->
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('dokumen.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection