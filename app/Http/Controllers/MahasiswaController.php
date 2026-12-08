<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    // manggil data
    public function index()
    {
        $mahasiswas = Mahasiswa::all();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    // buat data baru
    public function create()
    {
        return view('mahasiswa.create');
    }

    // validasi data baru/masukin data
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nim'     => 'required|string|max:20|unique:mahasiswa,nim',
            'nama'    => 'required|string|max:255',
            'jurusan' => 'required|string|max:100',
        ]);

        Mahasiswa::create($validatedData);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data Mahasiswa berhasil ditambahkan');
    }

    // manggil data yang mau di edit
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    // edit data yang sudah ada
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'nim'     => 'required|numeric|unique:mahasiswa,nim,' . $mahasiswa->id,
            'nama'    => 'required|string|min:3|max:100',
            'jurusan' => 'required|string|max:100',
        ]);

        $mahasiswa->update($validated);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    // hapus data
    public function destroy(Mahasiswa $mahasiswa)
    {
        // Menghapus record dari tabel database
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus!');
    }
}