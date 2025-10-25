@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Absensi Ekskul</h2>
    <form action="{{ route('absensi.update', $absensi->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Siswa</label>
            <select name="siswa_id" class="form-select" required>
                @foreach($siswas as $siswa)
                    <option value="{{ $siswa->id }}" {{ $absensi->siswa_id == $siswa->id ? 'selected' : '' }}>
                        {{ $siswa->nama }} ({{ $siswa->kelas }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Ekskul</label>
            <select name="ekstrakurikuler_id" class="form-select" required>
                @foreach($ekskuls as $ekskul)
                    <option value="{{ $ekskul->id }}" {{ $absensi->ekstrakurikuler_id == $ekskul->id ? 'selected' : '' }}>
                        {{ $ekskul->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $absensi->tanggal }}" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-select" required>
                @foreach(['Hadir','Izin','Sakit','Alpa'] as $st)
                    <option value="{{ $st }}" {{ $absensi->status == $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control">{{ $absensi->keterangan }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('absensi.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
