@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Daftar Jadwal Ekskul</h2>

    {{-- Tombol tambah hanya muncul untuk admin & pembimbing --}}
    @hasanyrole('admin')
        <a href="{{ route('jadwal.create') }}" class="btn btn-success mb-3">+ Tambah Jadwal</a>
    @endhasanyrole

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Ekskul</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Tempat</th>

                {{-- Kolom aksi hanya muncul untuk admin & pembimbing --}}
                @hasanyrole('admin')
                    <th>Aksi</th>
                @endhasanyrole
            </tr>
        </thead>
        <tbody>
            @forelse ($jadwal as $j)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $j->ekskul->nama }}</td>
                    <td>{{ $j->hari }}</td>
                    <td>{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                    <td>{{ $j->tempat }}</td>

                    {{-- Tombol aksi hanya untuk admin & pembimbing --}}
                    @hasanyrole('admin')
                        <td>
                            <a href="{{ route('jadwal.edit', $j->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('jadwal.destroy', $j->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Yakin hapus jadwal ini?')" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    @endhasanyrole
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Belum ada jadwal</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
