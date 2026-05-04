@extends('layouts.master')
@section('content')
<div class="container">
    <h2>Data Dokumen</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tombol tambah -->
    <a href="{{ route('dokumen.create') }}" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah Dokumen
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Dokumen</th>
                <th>SKKP</th> <!-- ✅ tambahan -->
                <th>File</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dokumen as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama_dokumen }}</td>
                <td>{{ $item->skkp->nomor_skkp ?? '-' }}</td>
                <td>
                    <a href="{{ asset('uploads/' . $item->file) }}" target="_blank" class="btn btn-info btn-sm">
                    <i class="ti ti-eye"></i> Lihat
                    </a>
                    <a href="{{ asset('uploads/' . $item->file) }}" download class="btn btn-success btn-sm">
                    <i class="ti ti-download"></i> Download
                    </a>
                </td>

                <td>
                    <a href="{{ route('dokumen.edit', $item->id) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Edit
                    </a>

                    <form action="{{ route('dokumen.destroy', $item->id) }}" method="POST" style="display:inline;">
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