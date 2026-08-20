@extends('layouts.app')
@section('title', 'Tambah Pemeriksaan')
@section('content')
<div class="card">
    <div class="card-header" style="background:linear-gradient(90deg,#e74a3b,#c0392b)">
        <h3 class="card-title text-white"><i class="fas fa-stethoscope me-2"></i> Tambah Data Pemeriksaan</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('pemeriksaan.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-procedures me-1 text-danger"></i> Pasien</label>
                        <select name="pasien_id" class="form-control @error('pasien_id') is-invalid @enderror">
                            <option value="">-- Pilih Pasien --</option>
                            @foreach($pasiens as $pasien)
                                <option value="{{ $pasien->id }}" {{ old('pasien_id') == $pasien->id ? 'selected' : '' }}>
                                    {{ $pasien->no_rm }} - {{ $pasien->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('pasien_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-user-md me-1 text-danger"></i> Dokter</label>
                        <select name="dokter_id" class="form-control @error('dokter_id') is-invalid @enderror">
                            <option value="">-- Pilih Dokter --</option>
                            @foreach($dokters as $dokter)
                                <option value="{{ $dokter->id }}" {{ old('dokter_id') == $dokter->id ? 'selected' : '' }}>
                                    {{ $dokter->nama }} - {{ $dokter->spesialisasi }}
                                </option>
                            @endforeach
                        </select>
                        @error('dokter_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label><i class="fas fa-calendar me-1 text-danger"></i> Tanggal Periksa</label>
                        <input type="date" name="tanggal_periksa" class="form-control @error('tanggal_periksa') is-invalid @enderror"
                               value="{{ old('tanggal_periksa') }}">
                        @error('tanggal_periksa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label><i class="fas fa-money-bill me-1 text-danger"></i> Biaya</label>
                        <input type="number" name="biaya" class="form-control @error('biaya') is-invalid @enderror"
                               value="{{ old('biaya') }}" placeholder="Contoh: 150000">
                        @error('biaya')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label><i class="fas fa-info-circle me-1 text-danger"></i> Status</label>
                        <select name="status_periksa" class="form-control @error('status_periksa') is-invalid @enderror">
                            <option value="menunggu">Menunggu</option>
                            <option value="selesai">Selesai</option>
                            <option value="batal">Batal</option>
                        </select>
                        @error('status_periksa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label><i class="fas fa-comment-medical me-1 text-danger"></i> Keluhan</label>
                        <textarea name="keluhan" class="form-control @error('keluhan') is-invalid @enderror"
                                  rows="2" placeholder="Keluhan pasien">{{ old('keluhan') }}</textarea>
                        @error('keluhan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-notes-medical me-1 text-danger"></i> Diagnosa</label>
                        <textarea name="diagnosa" class="form-control @error('diagnosa') is-invalid @enderror"
                                  rows="3" placeholder="Diagnosa dokter">{{ old('diagnosa') }}</textarea>
                        @error('diagnosa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-pills me-1 text-danger"></i> Resep Obat</label>
                        <textarea name="resep_obat" class="form-control @error('resep_obat') is-invalid @enderror"
                                  rows="3" placeholder="Resep obat">{{ old('resep_obat') }}</textarea>
                        @error('resep_obat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="mt-2">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
                <a href="{{ route('pemeriksaan.index') }}" class="btn btn-secondary ml-2">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection