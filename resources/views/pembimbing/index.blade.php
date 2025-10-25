@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Data Pembimbing</h2>
    <a href="{{ route('pembimbing.create') }}" class="btn btn-primary mb-3">+ Tambah Pembimbing</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kontak</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembimbings as $pembimbing)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pembimbing->nama }}</td>
                <td>{{ $pembimbing->kontak ?? '-' }}</td>
                <td>
                    <a href="{{ route('pembimbing.edit', $pembimbing->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('pembimbing.destroy', $pembimbing->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $pembimbings->links() }}
</div>
@endsection
