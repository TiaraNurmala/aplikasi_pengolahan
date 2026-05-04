@extends('layouts.master')

@section('content')
<div class="container">

    <h2>Data User</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('user.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah User
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($users as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->email }}</td>

                <td>
                    @if($item->role == 'admin')
                        <span class="badge bg-danger">Admin</span>

                    @elseif($item->role == 'user')
                        <span class="badge bg-success">User</span>

                    @elseif($item->role == 'petugas')
                        <span class="badge bg-primary">Petugas</span>

                    @else
                        <span class="badge bg-secondary">-</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('user.edit', $item->id) }}" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('user.destroy', $item->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            onclick="return confirm('Yakin hapus data?')"
                            class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
