<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    public function index()
    {
        $dokters = Dokter::all();
        return view('dokter.index', compact('dokters'));
    }

    public function create()
    {
        return view('dokter.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'         => 'required|string|max:100',
            'spesialisasi' => 'required|string|max:100',
            'no_telepon'   => 'required|string|max:20',
            'email'        => 'required|email|unique:dokters,email',
            'alamat'       => 'required|string',
            'status'       => 'required|in:aktif,nonaktif',
        ]);

        Dokter::create($request->all());
        return redirect()->route('dokter.index')
                         ->with('success', 'Data dokter berhasil ditambahkan!');
    }

    public function show(Dokter $dokter)
    {
        return view('dokter.show', compact('dokter'));
    }

    public function edit(Dokter $dokter)
    {
        return view('dokter.edit', compact('dokter'));
    }

    public function update(Request $request, Dokter $dokter)
    {
        $request->validate([
            'nama'         => 'required|string|max:100',
            'spesialisasi' => 'required|string|max:100',
            'no_telepon'   => 'required|string|max:20',
            'email'        => 'required|email|unique:dokters,email,' . $dokter->id,
            'alamat'       => 'required|string',
            'status'       => 'required|in:aktif,nonaktif',
        ]);

        $dokter->update($request->all());
        return redirect()->route('dokter.index')
                         ->with('success', 'Data dokter berhasil diupdate!');
    }

    public function destroy(Dokter $dokter)
    {
        $dokter->delete();
        return redirect()->route('dokter.index')
                         ->with('success', 'Data dokter berhasil dihapus!');
    }
}