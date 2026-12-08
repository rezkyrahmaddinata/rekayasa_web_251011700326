<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
   
public function index()
{
    $mahasiswas = Mahasiswa::all();

    return view('mahasiswa.index', compact('mahasiswas'));
}


    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:20|unique:mahasiswas,nim',
            'jurusan' => 'required|string|max:100',
        ]);

        Mahasiswa::create($validatedData);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data Mahasiswa berhasil ditambahkan');
    }

public function edit(Mahasiswa $mahasiswa)
{
    return view('mahasiswa.edit', compact('mahasiswa'));
}


   
public function update(Request $request, Mahasiswa $mahasiswa)
{
    $validated = $request->validate([
        'nim' => 'required|string|max:20|unique:mahasiswas,nim,' . $mahasiswa->id,
        'nama' => 'required|string|min:3|max:100',
        'jurusan' => 'required|string|max:100',
    ]);

    $mahasiswa->update($validated);

    return redirect()->route('mahasiswa.index')
        ->with('success', 'Data mahasiswa berhasil diperbarui!');
}


    public function destroy(Mahasiswa $mahasiswa)
    {
        // Menghapus record dari tabel database
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus!');
    }
}