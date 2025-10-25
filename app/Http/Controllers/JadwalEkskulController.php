<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use App\Models\JadwalEkskul;
use Illuminate\Http\Request;

class JadwalEkskulController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['role:admin']);
    // }

    public function index()
    {
        $jadwal = JadwalEkskul::with('ekskul')->get();
        return view('jadwal.index', compact('jadwal'));
    }

    // public function create()
    // {
    //     $ekskul = Ekstrakurikuler::all();
    //     return view('jadwal.create', compact('ekstrakurikuler'));
    // }
    public function create()
{
    $ekstrakurikuler = Ekstrakurikuler::all(); // ✅ pakai model yang benar
    return view('jadwal.create', compact('ekstrakurikuler')); // ✅ variabel sesuai dengan yang dilempar ke view
}


    public function store(Request $request)
    {
        $request->validate([
            'ekskul_id' => 'required',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'tempat' => 'required',
        ]);

        JadwalEkskul::create($request->all());

        return redirect()->route('jadwal.index')->with('success', 'Jadwal ekskul berhasil ditambahkan!');
    }

    public function edit(JadwalEkskul $jadwal)
    {
        $ekskuls = Ekstrakurikuler::all();
        return view('jadwal.edit', compact('jadwal', 'ekskuls'));
    }

    public function update(Request $request, JadwalEkskul $jadwal)
    {
        $request->validate([
            'ekskul_id' => 'required',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'tempat' => 'required',
        ]);

        $jadwal->update($request->all());

        return redirect()->route('jadwal.index')->with('success', 'Jadwal ekskul berhasil diperbarui!');
    }

    public function destroy(JadwalEkskul $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('jadwal.index')->with('success', 'Jadwal ekskul berhasil dihapus!');
    }
}
