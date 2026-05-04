@extends('layouts.master')
@section('content')
<div class="container">
    <h2>Edit Data User</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('user.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
        </div>

        <div class="mb-3">
            <label>Password (Kosongkan jika tidak diubah)</label>
            <input type="password" name="password" class="form-control">
        </div>

        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control">
                <option value="arsip" {{ $user->role == 'arsip' ? 'selected' : '' }}>Arsip</option>
                <option value="scan" {{ $user->role == 'scan' ? 'selected' : '' }}>Scan</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="fas fa-save"></i> Update
        </button>

        <a href="{{ route('user.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection
