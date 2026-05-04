@extends('layouts.master')
@section('content')
<div class="container">
    <h2>Edit Data SKKP</h2>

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

    <form action="{{ route('skkp.update', $skkp->id_skkp) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nomor SKKP</label>
            <input type="text" name="nomor_skkp" class="form-control"
                value="{{ $skkp->nomor_skkp }}">
        </div>

        <div class="mb-3">
            <label>Nama Wajib Pajak</label>
            <input type="text" name="nama_wajib_pajak" class="form-control"
                value="{{ $skkp->nama_wajib_pajak }}">
        </div>

        <div class="mb-3">
            <label>Tanggal SKKP</label>
            <input type="date" name="tanggal_skkp" class="form-control"
                value="{{ $skkp->tanggal_skkp }}">
        </div>

        <div class="mb-3">
            <label>Penaksir</label>
            <select name="id_penaksir" class="form-control">
                <option value="">-- Pilih Penaksir --</option>
                @foreach($penaksir as $p)
                    <option value="{{ $p->id_penaksir }}"
                        {{ $skkp->id_penaksir == $p->id_penaksir ? 'selected' : '' }}>
                        {{ $p->nama_penaksir }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('skkp.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection