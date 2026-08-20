<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index()
    {
        $pasiens = Pasien::all();
        return view('pasien.index', compact('pasiens'));
    }

    public function create()
    {
        return view('pasien.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_rm'        => 'required|string|max:20|unique:pasiens,no_rm',
            'nama'         => 'required|string|max:100',
            'jenis_kelamin'=> 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir'=> 'required|date',
            'no_telepon'   => 'required|string|max:20',
            'alamat'       => 'required|string',
        ]);

        Pasien::create($request->all());
        return redirect()->route('pasien.index')
                         ->with('success', 'Data pasien berhasil ditambahkan!');
    }

    public function show(Pasien $pasien)
    {
        return view('pasien.show', compact('pasien'));
    }

    public function edit(Pasien $pasien)
    {
        return view('pasien.edit', compact('pasien'));
    }

    public function update(Request $request, Pasien $pasien)
    {
        $request->validate([
            'no_rm'        => 'required|string|max:20|unique:pasiens,no_rm,' . $pasien->id,
            'nama'         => 'required|string|max:100',
            'jenis_kelamin'=> 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir'=> 'required|date',
            'no_telepon'   => 'required|string|max:20',
            'alamat'       => 'required|string',
        ]);

        $pasien->update($request->all());
        return redirect()->route('pasien.index')
                         ->with('success', 'Data pasien berhasil diupdate!');
    }

    public function destroy(Pasien $pasien)
    {
        $pasien->delete();
        return redirect()->route('pasien.index')
                         ->with('success', 'Data pasien berhasil dihapus!');
    }
}