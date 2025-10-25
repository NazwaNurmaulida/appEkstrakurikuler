<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;
use App\Models\Pembimbing;

class EkstrakurikulerController extends Controller
{
    public function index()
    {
        $ekskuls = Ekstrakurikuler::latest()->paginate(5);
        return view('ekskul.index', compact('ekskuls'));
    }


public function create()
{
    $pembimbings = Pembimbing::orderBy('nama')->get();
    return view('ekskul.create', compact('pembimbings'));
}

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'pembimbing_id' => 'nullable|exists:pembimbings,id',
            'jadwal' => 'required',
            'deskripsi' => 'nullable',
        ]);

        Ekstrakurikuler::create($request->all());
        return redirect()->route('ekskul.index')->with('success', 'Data ekskul berhasil ditambahkan.');
    }

    public function edit($id)
{
    $ekskul = Ekstrakurikuler::findOrFail($id);
    $pembimbings = Pembimbing::orderBy('nama')->get();
    return view('ekskul.edit', compact('ekskul', 'pembimbings'));
}

    public function update(Request $request, Ekstrakurikuler $ekskul)
    {
        $request->validate([
            'nama' => 'required',
            'pembimbing_id' => 'nullable|exists:pembimbings,id',
            'jadwal' => 'required',
            'deskripsi' => 'nullable',
        ]);

        $ekskul->update($request->all());
        return redirect()->route('ekskul.index')->with('success', 'Data ekskul berhasil diperbarui.');
    }

    public function destroy(Ekstrakurikuler $ekskul)
    {
        $ekskul->delete();
        return redirect()->route('ekskul.index')->with('success', 'Data ekskul berhasil dihapus.');
    }
}
