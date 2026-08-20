@extends('layouts.app')
@section('title', 'Data Pemeriksaan')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center"
         style="background:linear-gradient(90deg,#e74a3b,#c0392b)">
        <h3 class="card-title text-white"><i class="fas fa-stethoscope me-2"></i> Daftar Pemeriksaan</h3>
        <a href="{{ route('pemeriksaan.create') }}" class="btn btn-light btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah Pemeriksaan
        </a>
    </div>
    <div class="card-body">
        <table class="table table-hover table-bordered">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Tanggal</th>
                    <th>Keluhan</th>
                    <th>Biaya</th>
                    <th>Status</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pemeriksaans as $index => $periksa)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $periksa->pasien->nama }}</td>
                    <td>{{ $periksa->dokter->nama }}</td>
                    <td>{{ \Carbon\Carbon::parse($periksa->tanggal_periksa)->format('d/m/Y') }}</td>
                    <td>{{ Str::limit($periksa->keluhan, 30) }}</td>
                    <td>Rp {{ number_format($periksa->biaya, 0, ',', '.') }}</td>
                    <td>
                        @if($periksa->status_periksa == 'selesai')
                            <span class="badge badge-success">Selesai</span>
                        @elseif($periksa->status_periksa == 'menunggu')
                            <span class="badge badge-warning">Menunggu</span>
                        @else
                            <span class="badge badge-danger">Batal</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('pemeriksaan.show', $periksa->id) }}" class="btn btn-info btn-xs">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('pemeriksaan.edit', $periksa->id) }}" class="btn btn-warning btn-xs">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('pemeriksaan.destroy', $periksa->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data pemeriksaan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection