@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Data Pendaftaran Ekskul</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="mb-3">
        <a href="{{ route('pendaftaran.create') }}" class="btn btn-primary">+ Tambah Pendaftaran</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Ekskul</th>
                <th>Tanggal Daftar</th>
                {{-- <th>Status</th> --}}
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendaftarans as $index => $daftar)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $daftar->siswa->nama }}</td>
                <td>{{ $daftar->ekstrakurikuler->nama }}</td>
                <td>{{ $daftar->tanggal_daftar }}</td>
                {{-- <td>
                    <span class="badge
                        {{ $daftar->status == 'Diterima' ? 'bg-success' : ($daftar->status == 'Ditolak' ? 'bg-danger' : 'bg-warning text-dark') }}">
                        {{ $daftar->status }}
                    </span>
                </td> --}}
                <td>
                    <form action="{{ route('pendaftaran.destroy', $daftar->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada data pendaftaran.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $pendaftarans->links() }}
</div>
@endsection
