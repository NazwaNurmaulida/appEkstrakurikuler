<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $nilais = Nilai::with(['siswa', 'ekstrakurikuler'])->latest()->paginate(10);
        return view('nilai.index', compact('nilais'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('nama')->get();
        $ekskuls = Ekstrakurikuler::orderBy('nama')->get();
        return view('nilai.create', compact('siswas', 'ekskuls'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'ekstrakurikuler_id' => 'required|exists:ekstrakurikulers,id',
            'nilai' => 'required|integer|min:0|max:100',
            'keterangan' => 'nullable|string',
        ]);

        Nilai::create($request->all());
        return redirect()->route('nilai.index')->with('success', 'Data nilai berhasil ditambahkan.');
    }

    public function edit(Nilai $nilai)
    {
        $siswas = Siswa::orderBy('nama')->get();
        $ekskuls = Ekstrakurikuler::orderBy('nama')->get();
        return view('nilai.edit', compact('nilai', 'siswas', 'ekskuls'));
    }

    public function update(Request $request, Nilai $nilai)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'ekstrakurikuler_id' => 'required|exists:ekstrakurikulers,id',
            'nilai' => 'required|integer|min:0|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $nilai->update($request->all());
        return redirect()->route('nilai.index')->with('success', 'Data nilai berhasil diperbarui.');
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();
        return redirect()->route('nilai.index')->with('success', 'Data nilai berhasil dihapus.');
    }
}

