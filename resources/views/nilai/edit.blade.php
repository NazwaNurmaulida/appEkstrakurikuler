@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Nilai Ekskul</h2>
    <form action="{{ route('nilai.update', $nilai->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Siswa</label>
            <select name="siswa_id" class="form-select" required>
                @foreach($siswas as $s)
                    <option value="{{ $s->id }}" {{ $nilai->siswa_id == $s->id ? 'selected' : '' }}>
                        {{ $s->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Ekskul</label>
            <select name="ekstrakurikuler_id" class="form-select" required>
                @foreach($ekskuls as $e)
                    <option value="{{ $e->id }}" {{ $nilai->ekstrakurikuler_id == $e->id ? 'selected' : '' }}>
                        {{ $e->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Nilai</label>
            <input type="number" name="nilai" class="form-control" value="{{ $nilai->nilai }}" min="0" max="100" required>
        </div>

        <div class="mb-3">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="2">{{ $nilai->keterangan }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
