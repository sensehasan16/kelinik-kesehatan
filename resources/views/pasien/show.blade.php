@extends('layouts.app')
@section('title', 'Detail Pasien')
@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header" style="background:linear-gradient(90deg,#1cc88a,#17a673)">
                <h3 class="card-title text-white"><i class="fas fa-procedures me-2"></i> Detail Pasien</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr><th class="bg-light" width="160">No. RM</th><td><span class="badge badge-primary">{{ $pasien->no_rm }}</span></td></tr>
                    <tr><th class="bg-light">Nama</th><td>{{ $pasien->nama }}</td></tr>
                    <tr><th class="bg-light">Jenis Kelamin</th><td>{{ $pasien->jenis_kelamin }}</td></tr>
                    <tr><th class="bg-light">Tanggal Lahir</th><td>{{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->format('d F Y') }}</td></tr>
                    <tr><th class="bg-light">No. Telepon</th><td>{{ $pasien->no_telepon }}</td></tr>
                    <tr><th class="bg-light">Alamat</th><td>{{ $pasien->alamat }}</td></tr>
                </table>
                <a href="{{ route('pasien.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
                <a href="{{ route('pasien.edit', $pasien->id) }}" class="btn btn-warning ml-2">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header" style="background:linear-gradient(90deg,#4e73df,#667eea)">
                <h3 class="card-title text-white"><i class="fas fa-history me-2"></i> Riwayat Pemeriksaan</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr><th>Tanggal</th><th>Dokter</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($pasien->pemeriksaans as $p)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_periksa)->format('d/m/Y') }}</td>
                            <td>{{ $p->dokter->nama }}</td>
                            <td>
                                @if($p->status_periksa == 'selesai')
                                    <span class="badge badge-success">Selesai</span>
                                @elseif($p->status_periksa == 'menunggu')
                                    <span class="badge badge-warning">Menunggu</span>
                                @else
                                    <span class="badge badge-danger">Batal</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">Belum ada riwayat</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection