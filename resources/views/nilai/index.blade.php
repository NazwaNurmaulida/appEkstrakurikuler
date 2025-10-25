@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Data Nilai Ekskul</h2>

    {{-- Tombol tambah hanya muncul untuk admin & pembimbing --}}
    @hasanyrole('pembimbing')
        <a href="{{ route('nilai.create') }}" class="btn btn-primary mb-3">+ Tambah Nilai</a>
    @endhasanyrole

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Ekskul</th>
                <th>Nilai</th>
                <th>Keterangan</th>
                {{-- Kolom aksi hanya untuk admin & pembimbing --}}
                @hasanyrole('pembimbing')
                    <th>Aksi</th>
                @endhasanyrole
            </tr>
        </thead>
        <tbody>
            @foreach($nilais as $nilai)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $nilai->siswa->nama ?? '-' }}</td>
                <td>{{ $nilai->ekstrakurikuler->nama ?? '-' }}</td>
                <td>{{ $nilai->nilai }}</td>
                <td>{{ $nilai->keterangan ?? '-' }}</td>

                {{-- Tombol edit & hapus hanya untuk admin & pembimbing --}}
                @hasanyrole('pembimbing')
                <td>
                    <a href="{{ route('nilai.edit', $nilai->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('nilai.destroy', $nilai->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                    </form>
                </td>
                @endhasanyrole
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $nilais->links() }}
</div>
@endsection
