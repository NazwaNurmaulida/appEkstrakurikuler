@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Daftar Ekstrakurikuler</h2>
    <a href="{{ route('ekskul.create') }}" class="btn btn-primary mb-3">+ Tambah Ekskul</a>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">{{ $message }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Ekstrakurikuler</th>
                <th>Pembimbing</th>
                <th>Jadwal</th>
                <th>Deskripsi</th>
                <th width="150px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ekskuls as $index => $e)
                <tr>
                    <td>{{ $index + $ekskuls->firstItem() }}</td>
                    <td>{{ $e->nama }}</td>
                    <td>{{ $e->pembimbing->nama ?? '-' }}</td>
                    <td>{{ $e->jadwal }}</td>
                    <td>{{ $e->deskripsi }}</td>
                    <td>
                        <a href="{{ route('ekskul.edit', $e->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('ekskul.destroy', $e->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $ekskuls->links() }}
</div>
@endsection
