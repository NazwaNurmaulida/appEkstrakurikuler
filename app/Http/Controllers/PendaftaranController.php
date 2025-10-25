<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Siswa;
use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index()
    {
        $pendaftarans = Pendaftaran::with(['siswa', 'ekstrakurikuler'])->latest()->paginate(10);
        return view('pendaftaran.index', compact('pendaftarans'));
    }

    public function create()
    {
        $siswas = Siswa::all();
        $ekskuls = Ekstrakurikuler::all();
        return view('pendaftaran.create', compact('siswas', 'ekskuls'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'ekstrakurikuler_id' => 'required|exists:ekstrakurikulers,id',
        ]);

        // Cek jika sudah terdaftar
        $cek = Pendaftaran::where('siswa_id', $request->siswa_id)
                          ->where('ekstrakurikuler_id', $request->ekstrakurikuler_id)
                          ->first();

        if ($cek) {
            return redirect()->back()->with('error', 'Siswa sudah terdaftar di ekskul ini!');
        }

        Pendaftaran::create([
            'siswa_id' => $request->siswa_id,
            'ekstrakurikuler_id' => $request->ekstrakurikuler_id,
            'tanggal_daftar' => now(),
            'status' => 'Menunggu',
        ]);

        return redirect()->route('pendaftaran.index')->with('success', 'Pendaftaran berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        Pendaftaran::findOrFail($id)->delete();
        return redirect()->route('pendaftaran.index')->with('success', 'Data pendaftaran dihapus.');
    }
}
