<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;


class MahasiswaController extends Controller
{
    // manggil data
    public function index() {
        $mahasiswas = Mahasiswa::all();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    // buat data baru
    public function create() {
        return view('mahasiswa.create');
    }

    // validasi data baru/masukin data
    public function store(Request $request) {
        
    $validatedData = $request->validate([
        'nama'    => 'required|string|max:255',
        'nim'     => 'required|string|max:20|unique:mahasiswas,nim',
        'jurusan' => 'required|string|max:100',
    ]);

    Mahasiswa::create($validatedData);

    return redirect()->route('mahasiswa.index')
        ->with('success', 'Data Mahasiswa berhasil ditambahkan');
    }

    // manggil data yang mau di edit
    public function edit(Mahasiswa $mahasiswa) {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }
    
    // edit data yang sudah ada
    public function update(Request $request, Mahasiswa $mahasiswa) {
    $validated = $request->validate([
        'nim'     => 'required|numeric|unique:mahasiswas,nim,' . $mahasiswa->id,
        'nama'    => 'required|string|min:3|max:100',
        'jurusan' => 'required|string|max:100',
    ]);

    $mahasiswa->update($validated);

    return redirect()->route('mahasiswa.index')
        ->with('success', 'Data mahasiswa berhasil diperbarui!');
        
    }

    // hapus data
    public function destroy(Mahasiswa $mahasiswa) {
    // Menghapus record dari tabel database
    $mahasiswa->delete();

    return redirect()->route('mahasiswa.index')
        ->with('success', 'Data mahasiswa berhasil dihapus!');
        
    }
    // public function indexx()
    // {
    //     $mahasiswa = Mahasiswa::all();

    //     return response()->json([
    //         'status' => 'success',
    //         'data'   => $mahasiswa
    //     ]);
    // }

    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'nim'     => 'required|unique:mahasiswas',
    //         'nama'    => 'required',
    //         'jurusan' => 'required',
    //     ]);

    //     $data = Mahasiswa::create($validated);

    //     return response()->json([
    //         'message' => 'Data mahasiswa berhasil ditambahkan!',
    //         'data'    => $data
    //     ], 201);
    // }

    // public function show($id)
    // {
    //     $mahasiswa = Mahasiswa::findOrFail($id);
    //     return response()->json($mahasiswa);
    // }

    // public function index()
    // {
    //     $mahasiswas = Mahasiswa::all();
    //     return view('mahasiswa.index', compact('mahasiswas'));
    // }
}
