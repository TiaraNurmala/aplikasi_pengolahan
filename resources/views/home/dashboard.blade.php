@extends('layouts.master')
@section('content')

<div class="container mb-3">
    <h5>
        Login sebagai: {{ auth()->user()->name }} ({{ auth()->user()->role }})
    </h5>
</div>

<div class="row g-4">

    {{-- USER (ADMIN) --}}
    @if(auth()->user()->role == 'user')

    <div class="col-md-6 col-xl-3">
        <a href="{{ route('penaksir.index') }}" class="text-decoration-none text-dark">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Penaksir</h6>
                    <h3>{{ $totalPenaksir }}</h3>
                    <p class="text-muted mb-0">Jumlah data penaksir</p>
                </div>
                <div class="bg-light-success text-success p-3 rounded-bottom">
                    <i class="ti ti-user"></i>
                </div>
            </div>
        </a>
    </div>

    @endif


    {{-- SEMUA ROLE --}}
    @if(auth()->user()->role == 'user' || auth()->user()->role == 'scan' || auth()->user()->role == 'arsip')

    <!-- CARD SKKP -->
    <div class="col-md-6 col-xl-3">
        <a href="{{ route('skkp.index') }}" class="text-decoration-none text-dark">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total SKKP</h6>
                    <h3>{{ $totalSkkp }}</h3>
                    <p class="text-muted mb-0">Jumlah data SKKP</p>
                </div>
                <div class="bg-light-warning text-warning p-3 rounded-bottom">
                    <i class="ti ti-file-text"></i>
                </div>
            </div>
        </a>
    </div>

    <!-- CARD DOKUMEN -->
    <div class="col-md-6 col-xl-3">
        <a href="{{ route('dokumen.index') }}" class="text-decoration-none text-dark">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Dokumen</h6>
                    <h3>{{ $totalDokumen }}</h3>
                    <p class="text-muted mb-0">Jumlah dokumen</p>
                </div>
                <div class="bg-light-danger text-danger p-3 rounded-bottom">
                    <i class="ti ti-folder"></i>
                </div>
            </div>
        </a>
    </div>

    @endif

</div>

{{-- TABLE --}}
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Data SKKP Terbaru</h5>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor SKKP</th>
                                <th>Nama Wajib Pajak</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($skkpTerbaru as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nomor_skkp }}</td>
                                <td>{{ $item->nama_wajib_pajak }}</td>
                                <td>{{ $item->tanggal_skkp }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection