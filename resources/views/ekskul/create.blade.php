@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Tambah Ekskul</h2>
    <form action="{{ route('ekskul.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Ekstrakurikuler</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
    <label>Pembimbing</label>
    <select name="pembimbing_id" class="form-select">
        <option value="">-- Pilih Pembimbing --</option>
        @foreach($pembimbings as $p)
            <option value="{{ $p->id }}">{{ $p->nama }}</option>
        @endforeach
    </select>
</div>
        <div class="mb-3">
            <label>Jadwal</label>
            <select name="jadwal" class="form-select" required>
                <option value="" disabled selected>-- Pilih Hari --</option>
                <option value="Senin">Senin</option>
                <option value="Selasa">Selasa</option>
                <option value="Rabu">Rabu</option>
                <option value="Kamis">Kamis</option>
                <option value="Jumat">Jumat</option>
                <option value="Sabtu">Sabtu</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('ekskul.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
