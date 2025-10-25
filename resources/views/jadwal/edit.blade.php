@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Jadwal Ekskul</h2>
    <form action="{{ route('jadwal_ekskul.update', $jadwal_ekskul->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Ekskul</label>
            <select name="ekstrakurikuler_id" class="form-select" required>
                @foreach($ekskuls as $e)
                    <option value="{{ $e->id }}" {{ $e->id == $jadwal_ekskul->ekskul_id ? 'selected' : '' }}>{{ $e->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Hari</label>
            <select name="hari" class="form-select" required>
                @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $hari)
                    <option {{ $jadwal_ekskul->hari == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Jam Mulai</label>
            <input type="time" name="jam_mulai" class="form-control" value="{{ $jadwal_ekskul->jam_mulai }}" required>
        </div>
        <div class="mb-3">
            <label>Jam Selesai</label>
            <input type="time" name="jam_selesai" class="form-control" value="{{ $jadwal_ekskul->jam_selesai }}" required>
        </div>
        <div class="mb-3">
            <label>Tempat</label>
            <input type="text" name="tempat" class="form-control" value="{{ $jadwal_ekskul->tempat }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('jadwal_ekskul.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
