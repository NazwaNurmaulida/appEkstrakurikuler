@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Pembimbing</h2>
    <form action="{{ route('pembimbing.update', $pembimbing->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Pembimbing</label>
            <input type="text" name="nama" class="form-control" value="{{ $pembimbing->nama }}" required>
        </div>
         <div class="mb-3">
            <label>Kontak</label>
            <input type="text" name="kontak" class="form-control" value="{{ $pembimbing->kontak }}">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('pembimbing.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
