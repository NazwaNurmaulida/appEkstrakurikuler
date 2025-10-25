@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Ekskul</h2>
    <form action="{{ route('ekskul.update', $ekskul->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Ekstrakurikuler</label>
            <input type="text" name="nama" class="form-control" value="{{ $ekskul->nama }}" required>
        </div>

        <div class="mb-3">
    <label>Pembimbing</label>
    <select name="pembimbing_id" class="form-select">
        <option value="">-- Pilih Pembimbing --</option>
        @foreach($pembimbings as $p)
            <option value="{{ $p->id }}" {{ $ekskul->pembimbing_id == $p->id ? 'selected' : '' }}>
                {{ $p->nama }}
            </option>
        @endforeach
    </select>
</div>


        <div class="mb-3">
            <label>Jadwal</label>
            <select name="jadwal" class="form-select" required>
                <option value="" disabled>-- Pilih Hari --</option>
                <option value="Senin"  {{ $ekskul->jadwal == 'Senin' ? 'selected' : '' }}>Senin</option>
                <option value="Selasa" {{ $ekskul->jadwal == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                <option value="Rabu"   {{ $ekskul->jadwal == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                <option value="Kamis"  {{ $ekskul->jadwal == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                <option value="Jumat"  {{ $ekskul->jadwal == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                <option value="Sabtu"  {{ $ekskul->jadwal == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3">{{ $ekskul->deskripsi }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('ekskul.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
