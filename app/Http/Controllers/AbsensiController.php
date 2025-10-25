<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensis = Absensi::with(['siswa', 'ekstrakurikuler'])->orderBy('tanggal', 'desc')->paginate(10);
        return view('absensi.index', compact('absensis'));
    }

    public function create()
    {
        $siswas = Siswa::all();
        $ekskuls = Ekstrakurikuler::all();
        return view('absensi.create-massal', compact('siswas', 'ekskuls'));
    }

    public function edit($id)
    {
    $absensi = Absensi::findOrFail($id);
    $siswas = \App\Models\Siswa::all();
    $ekskuls = \App\Models\Ekstrakurikuler::all();
    return view('absensi.edit', compact('absensi', 'siswas', 'ekskuls'));
    }

public function update(Request $request, $id)
{
    $request->validate([
        'siswa_id' => 'required|exists:siswas,id',
        'ekstrakurikuler_id' => 'required|exists:ekstrakurikulers,id',
        'tanggal' => 'required|date',
        'status' => 'required',
    ]);

    $absensi = Absensi::findOrFail($id);
    $absensi->update($request->all());

    return redirect()->route('absensi.index')->with('success', 'Data absensi berhasil diperbarui.');
}

public function destroy($id)
{
    $absensi = Absensi::findOrFail($id);
    $absensi->delete();

    return redirect()->route('absensi.index')->with('success', 'Data absensi berhasil dihapus.');
}


    public function storeMassal(Request $request)
    {
        $request->validate([
            'ekstrakurikuler_id' => 'required|exists:ekstrakurikulers,id',
            'tanggal' => 'required|date',
            'status' => 'required|array',
        ]);

        foreach ($request->status as $siswa_id => $status) {
            Absensi::create([
                'siswa_id' => $siswa_id,
                'ekstrakurikuler_id' => $request->ekstrakurikuler_id,
                'tanggal' => $request->tanggal,
                'status' => $status,
                'created_by' => Auth::id(),
            ]);
        }

        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil disimpan untuk semua siswa.');
    }
}

