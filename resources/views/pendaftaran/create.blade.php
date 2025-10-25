@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Form Pendaftaran Ekskul</h2>

    <form action="{{ route('pendaftaran.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="siswa_id" class="form-label">Nama Siswa</label>
            <select name="siswa_id" class="form-select" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($siswas as $siswa)
                    <option value="{{ $siswa->id }}">{{ $siswa->nama }} ({{ $siswa->kelas }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="ekstrakurikuler_id" class="form-label">Pilih Ekskul</label>
            <select name="ekstrakurikuler_id" class="form-select" required>
                <option value="">-- Pilih Ekskul --</option>
                @foreach($ekskuls as $ekskul)
                    <option value="{{ $ekskul->id }}">{{ $ekskul->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="text-end">
            <button type="submit" class="btn btn-success">Daftarkan</button>
            <a href="{{ route('pendaftaran.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
