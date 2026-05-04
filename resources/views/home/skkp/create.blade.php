@extends('layouts.master')
@section('content')
<div class="container">
    <h2>Tambah Data SKKP</h2>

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

    <form action="{{ route('skkp.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nomor SKKP</label>
            <input type="text" name="nomor_skkp" class="form-control" placeholder="Masukkan nomor SKKP">
        </div>

        <div class="mb-3">
            <label>Nama Wajib Pajak</label>
            <input type="text" name="nama_wajib_pajak" class="form-control" placeholder="Masukkan nama wajib pajak">
        </div>

        <div class="mb-3">
            <label>Tanggal SKKP</label>
            <input type="date" name="tanggal_skkp" class="form-control">
        </div>

        <div class="mb-3">
            <label>Penaksir</label>
            <select name="id_penaksir" class="form-control">
                <option value="">-- Pilih Penaksir --</option>
                @foreach($penaksir as $p)
                    <option value="{{ $p->id_penaksir }}">
                        {{ $p->nama_penaksir }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('skkp.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection