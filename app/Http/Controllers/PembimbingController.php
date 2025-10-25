<?php
namespace App\Http\Controllers;

use App\Models\Pembimbing;
use Illuminate\Http\Request;

class PembimbingController extends Controller
{
    public function index()
    {
        $pembimbings = Pembimbing::latest()->paginate(5);
        return view('pembimbing.index', compact('pembimbings'));
    }

    public function create()
    {
        return view('pembimbing.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'jabatan' => 'nullable|string|max:100',
            'kontak' => 'nullable|string|max:100',
        ]);

        Pembimbing::create($request->all());
        return redirect()->route('pembimbing.index')->with('success', 'Data pembimbing berhasil ditambahkan.');
    }

    public function edit(Pembimbing $pembimbing)
    {
        return view('pembimbing.edit', compact('pembimbing'));
    }

    public function update(Request $request, Pembimbing $pembimbing)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'jabatan' => 'nullable|string|max:100',
            'kontak' => 'nullable|string|max:100',
        ]);

        $pembimbing->update($request->all());
        return redirect()->route('pembimbing.index')->with('success', 'Data pembimbing berhasil diperbarui.');
    }

    public function destroy(Pembimbing $pembimbing)
    {
        $pembimbing->delete();
        return redirect()->route('pembimbing.index')->with('success', 'Data pembimbing berhasil dihapus.');
    }
}
