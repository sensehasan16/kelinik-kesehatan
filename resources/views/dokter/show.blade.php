@extends('layouts.app')
@section('title', 'Detail Dokter')
@section('content')
<div class="card">
    <div class="card-header" style="background:linear-gradient(90deg,#1cc88a,#17a673)">
        <h3 class="card-title text-white"><i class="fas fa-user-md me-2"></i> Detail Dokter</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th width="200" class="bg-light">Nama</th><td>{{ $dokter->nama }}</td></tr>
            <tr><th class="bg-light">Spesialisasi</th><td><span class="badge badge-info">{{ $dokter->spesialisasi }}</span></td></tr>
            <tr><th class="bg-light">No. Telepon</th><td>{{ $dokter->no_telepon }}</td></tr>
            <tr><th class="bg-light">Email</th><td>{{ $dokter->email }}</td></tr>
            <tr><th class="bg-light">Alamat</th><td>{{ $dokter->alamat }}</td></tr>
            <tr><th class="bg-light">Status</th>
                <td>
                    @if($dokter->status == 'aktif')
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-secondary">Nonaktif</span>
                    @endif
                </td>
            </tr>
        </table>
        <a href="{{ route('dokter.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
        <a href="{{ route('dokter.edit', $dokter->id) }}" class="btn btn-warning ml-2">
            <i class="fas fa-edit me-1"></i> Edit
        </a>
    </div>
</div>
@endsection