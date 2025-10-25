@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Data Absensi Ekstrakurikuler</h2>
    <a href="{{ route('absensi.create') }}" class="btn btn-primary mb-3">+ Tambah Absensi</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Siswa</th>
                <th>Ekskul</th>
                <th>Status</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($absensis as $i => $absensi)
                <tr>
                    <td>{{ $i + $absensis->firstItem() }}</td>
                    <td>{{ \Carbon\Carbon::parse($absensi->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $absensi->siswa->nama }}</td>
                    <td>{{ $absensi->ekstrakurikuler->nama }}</td>
                    <td>
                        @switch($absensi->status)
                            @case('Hadir')
                                <span class="badge bg-success">Hadir</span>
                                @break
                            @case('Izin')
                                <span class="badge bg-warning text-dark">Izin</span>
                                @break
                            @case('Sakit')
                                <span class="badge bg-info text-dark">Sakit</span>
                                @break
                            @case('Alpa')
                                <span class="badge bg-danger">Alpa</span>
                                @break
                        @endswitch
                    </td>
                    <td>{{ $absensi->keterangan ?? '-' }}</td>
                    <td>
                        <a href="{{ route('absensi.edit', $absensi->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('absensi.destroy', $absensi->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Belum ada data absensi</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $absensis->links() }}
</div>
@endsection
