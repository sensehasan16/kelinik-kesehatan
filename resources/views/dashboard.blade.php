@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="info-box" style="background:linear-gradient(135deg,#4e73df,#667eea)">
            <span class="info-box-icon"><i class="fas fa-user-md"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-white font-weight-bold">Total Dokter</span>
                <span class="info-box-number text-white" style="font-size:2rem;font-weight:700">
                    {{ \App\Models\Dokter::count() }}
                </span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box" style="background:linear-gradient(135deg,#1cc88a,#17a673)">
            <span class="info-box-icon"><i class="fas fa-procedures"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-white font-weight-bold">Total Pasien</span>
                <span class="info-box-number text-white" style="font-size:2rem;font-weight:700">
                    {{ \App\Models\Pasien::count() }}
                </span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box" style="background:linear-gradient(135deg,#f6c23e,#e0a800)">
            <span class="info-box-icon"><i class="fas fa-stethoscope"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-white font-weight-bold">Total Pemeriksaan</span>
                <span class="info-box-number text-white" style="font-size:2rem;font-weight:700">
                    {{ \App\Models\Pemeriksaan::count() }}
                </span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="info-box" style="background:linear-gradient(135deg,#e74a3b,#c0392b)">
            <span class="info-box-icon"><i class="fas fa-calendar-check"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-white font-weight-bold">Periksa Hari Ini</span>
                <span class="info-box-number text-white" style="font-size:2rem;font-weight:700">
                    {{ \App\Models\Pemeriksaan::whereDate('tanggal_periksa', today())->count() }}
                </span>
            </div>
        </div>
    </div>
</div>

<div class="row mt-2">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center"
                 style="background:linear-gradient(90deg,#4e73df,#667eea)">
                <h3 class="card-title text-white mb-0">
                    <i class="fas fa-stethoscope me-2"></i> Pemeriksaan Terbaru
                </h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(\App\Models\Pemeriksaan::with(['pasien','dokter'])->latest()->take(5)->get() as $p)
                        <tr>
                            <td>{{ $p->pasien->nama }}</td>
                            <td>{{ $p->dokter->nama }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_periksa)->format('d/m/Y') }}</td>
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
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Belum ada data pemeriksaan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center"
                 style="background:linear-gradient(90deg,#1cc88a,#17a673)">
                <h3 class="card-title text-white mb-0">
                    <i class="fas fa-user-md me-2"></i> Dokter Aktif
                </h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nama Dokter</th>
                            <th>Spesialisasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(\App\Models\Dokter::where('status','aktif')->take(5)->get() as $d)
                        <tr>
                            <td>{{ $d->nama }}</td>
                            <td><span class="badge badge-info">{{ $d->spesialisasi }}</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Belum ada data dokter
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection