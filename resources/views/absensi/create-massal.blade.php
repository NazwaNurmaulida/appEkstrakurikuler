@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Absensi Massal Ekstrakurikuler</h2>

    <form action="{{ route('absensi.storeMassal') }}" method="POST">
        @csrf

        <div class="row mb-3">
            <div class="col-md-4">
                <label for="ekstrakurikuler_id" class="form-label">Pilih Ekstrakurikuler</label>
                <select name="ekstrakurikuler_id" class="form-select" required>
                    <option value="">-- Pilih Ekskul --</option>
                    @foreach($ekskuls as $ekskul)
                        <option value="{{ $ekskul->id }}">{{ $ekskul->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>
        </div>

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Status Kehadiran</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($siswas as $index => $siswa)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $siswa->nama }}</td>
                        <td>{{ $siswa->kelas }}</td>
                        <td>
                            <select name="status[{{ $siswa->id }}]" class="form-select" required>
                                <option value="Hadir">Hadir</option>
                                <option value="Izin">Izin</option>
                                <option value="Sakit">Sakit</option>
                                <option value="Alpa">Tanpa Keterangan</option>
                            </select>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-end">
            <button type="submit" class="btn btn-success">Simpan Absensi</button>
            <a href="{{ route('absensi.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
