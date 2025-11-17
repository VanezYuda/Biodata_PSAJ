<?php

namespace App\Http\Controllers;

use App\models\Siswa;
use App\models\Jurusan;
use App\models\Kelas;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswas = Siswa::all();
        $jurusans = Jurusan::all();
        $kelas = Kelas::all();
        return view('siswas.index', compact('siswas', 'jurusans', 'kelas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswas = Siswa::all();
        $jurusans = Jurusan::all();
        $kelas = Kelas::all();
        return view('siswas.create', compact('siswas', 'jurusans', 'kelas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|string|max:100',
            'nama' => 'required|string|max:100',
            'kelamin' => 'required|string|max:100',
            'jurusan_id' => 'required|exists:jurusans,id',
            'kelas_id' => 'required|exists:kelas,id',
        ]);
        Siswa::create($request->all());
        return redirect()->route('siswas.index')->with('success', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $siswas = Siswa::findOrFail($id);
        $jurusans = Jurusan::all();
        $kelas = Kelas::all();
        return view('siswas.edit', compact('siswas', 'jurusans', 'kelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'kelamin' => 'required|string|max:100',
            'jurusan_id' => 'required|exists:jurusans,id',
            'kelas_id' => 'required|exists:kelas,id',
        ]);
        $siswas = Siswa::findOrFail($id);
        $siswas->update($request->all());
        return redirect()->route('siswas.index')->with('success', 'Data berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $siswas = Siswa::findOrFail($id);
        $siswas->delete();
        return redirect()->route('siswas.index')->with('success', 'Data berhasil dihapus!');
    }
}
