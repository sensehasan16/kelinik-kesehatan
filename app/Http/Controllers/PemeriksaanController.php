<?php

namespace App\Http\Controllers;

use App\Models\Pemeriksaan;
use App\Models\Pasien;
use App\Models\Dokter;
use Illuminate\Http\Request;

class PemeriksaanController extends Controller
{
    public function index()
    {
        $pemeriksaans = Pemeriksaan::with(['pasien', 'dokter'])->get();
        return view('pemeriksaan.index', compact('pemeriksaans'));
    }

    public function create()
    {
        $pasiens = Pasien::all();
        $dokters = Dokter::where('status', 'aktif')->get();
        return view('pemeriksaan.create', compact('pasiens', 'dokters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pasien_id'      => 'required|exists:pasiens,id',
            'dokter_id'      => 'required|exists:dokters,id',
            'tanggal_periksa'=> 'required|date',
            'keluhan'        => 'required|string',
            'diagnosa'       => 'required|string',
            'resep_obat'     => 'required|string',
            'biaya'          => 'required|numeric|min:0',
            'status_periksa' => 'required|in:menunggu,selesai,batal',
        ]);

        Pemeriksaan::create($request->all());
        return redirect()->route('pemeriksaan.index')
                         ->with('success', 'Data pemeriksaan berhasil ditambahkan!');
    }

    public function show(Pemeriksaan $pemeriksaan)
    {
        return view('pemeriksaan.show', compact('pemeriksaan'));
    }

    public function edit(Pemeriksaan $pemeriksaan)
    {
        $pasiens = Pasien::all();
        $dokters = Dokter::where('status', 'aktif')->get();
        return view('pemeriksaan.edit', compact('pemeriksaan', 'pasiens', 'dokters'));
    }

    public function update(Request $request, Pemeriksaan $pemeriksaan)
    {
        $request->validate([
            'pasien_id'      => 'required|exists:pasiens,id',
            'dokter_id'      => 'required|exists:dokters,id',
            'tanggal_periksa'=> 'required|date',
            'keluhan'        => 'required|string',
            'diagnosa'       => 'required|string',
            'resep_obat'     => 'required|string',
            'biaya'          => 'required|numeric|min:0',
            'status_periksa' => 'required|in:menunggu,selesai,batal',
        ]);

        $pemeriksaan->update($request->all());
        return redirect()->route('pemeriksaan.index')
                         ->with('success', 'Data pemeriksaan berhasil diupdate!');
    }

    public function destroy(Pemeriksaan $pemeriksaan)
    {
        $pemeriksaan->delete();
        return redirect()->route('pemeriksaan.index')
                         ->with('success', 'Data pemeriksaan berhasil dihapus!');
    }
}