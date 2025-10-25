@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Tambah Pembimbing</h2>
    <form action="{{ route('pembimbing.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Pembimbing</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kontak</label>
            <input type="text" name="kontak" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('pembimbing.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
