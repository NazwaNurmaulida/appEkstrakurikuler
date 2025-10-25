@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Tambah Nilai Ekskul</h2>
    <form action="{{ route('nilai.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Siswa</label>
            <select name="siswa_id" class="form-select" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($siswas as $s)
                    <option value="{{ $s->id }}">{{ $s->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Ekskul</label>
            <select name="ekstrakurikuler_id" class="form-select" required>
                <option value="">-- Pilih Ekskul --</option>
                @foreach($ekskuls as $e)
                    <option value="{{ $e->id }}">{{ $e->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Nilai</label>
            <input type="number" name="nilai" class="form-control" min="0" max="100" required>
        </div>

        <div class="mb-3">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="2"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
