@extends('layouts.app')
@section('title', 'Edit Pemeriksaan')
@section('content')
<div class="card">
    <div class="card-header" style="background:linear-gradient(90deg,#f6c23e,#e0a800)">
        <h3 class="card-title text-white"><i class="fas fa-edit me-2"></i> Edit Data Pemeriksaan</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('pemeriksaan.update', $pemeriksaan->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-procedures me-1 text-warning"></i> Pasien</label>
                        <select name="pasien_id" class="form-control">
                            @foreach($pasiens as $pasien)
                                <option value="{{ $pasien->id }}" {{ $pemeriksaan->pasien_id == $pasien->id ? 'selected' : '' }}>
                                    {{ $pasien->no_rm }} - {{ $pasien->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-user-md me-1 text-warning"></i> Dokter</label>
                        <select name="dokter_id" class="form-control">
                            @foreach($dokters as $dokter)
                                <option value="{{ $dokter->id }}" {{ $pemeriksaan->dokter_id == $dokter->id ? 'selected' : '' }}>
                                    {{ $dokter->nama }} - {{ $dokter->spesialisasi }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label><i class="fas fa-calendar me-1 text-warning"></i> Tanggal Periksa</label>
                        <input type="date" name="tanggal_periksa" class="form-control"
                               value="{{ old('tanggal_periksa', $pemeriksaan->tanggal_periksa) }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label><i class="fas fa-money-bill me-1 text-warning"></i> Biaya</label>
                        <input type="number" name="biaya" class="form-control"
                               value="{{ old('biaya', $pemeriksaan->biaya) }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label><i class="fas fa-info-circle me-1 text-warning"></i> Status</label>
                        <select name="status_periksa" class="form-control">
                            <option value="menunggu" {{ $pemeriksaan->status_periksa == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="selesai" {{ $pemeriksaan->status_periksa == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="batal" {{ $pemeriksaan->status_periksa == 'batal' ? 'selected' : '' }}>Batal</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label><i class="fas fa-comment-medical me-1 text-warning"></i> Keluhan</label>
                        <textarea name="keluhan" class="form-control" rows="2">{{ old('keluhan', $pemeriksaan->keluhan) }}</textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-notes-medical me-1 text-warning"></i> Diagnosa</label>
                        <textarea name="diagnosa" class="form-control" rows="3">{{ old('diagnosa', $pemeriksaan->diagnosa) }}</textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-pills me-1 text-warning"></i> Resep Obat</label>
                        <textarea name="resep_obat" class="form-control" rows="3">{{ old('resep_obat', $pemeriksaan->resep_obat) }}</textarea>
                    </div>
                </div>
            </div>
            <div class="mt-2">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save me-1"></i> Update
                </button>
                <a href="{{ route('pemeriksaan.index') }}" class="btn btn-secondary ml-2">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection