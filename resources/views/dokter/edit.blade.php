@extends('layouts.app')
@section('title', 'Edit Dokter')
@section('content')
<div class="card">
    <div class="card-header" style="background:linear-gradient(90deg,#f6c23e,#e0a800)">
        <h3 class="card-title text-white"><i class="fas fa-edit me-2"></i> Edit Data Dokter</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('dokter.update', $dokter->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-user me-1 text-warning"></i> Nama Dokter</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $dokter->nama) }}">
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-stethoscope me-1 text-warning"></i> Spesialisasi</label>
                        <input type="text" name="spesialisasi" class="form-control @error('spesialisasi') is-invalid @enderror"
                               value="{{ old('spesialisasi', $dokter->spesialisasi) }}">
                        @error('spesialisasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-phone me-1 text-warning"></i> No. Telepon</label>
                        <input type="text" name="no_telepon" class="form-control @error('no_telepon') is-invalid @enderror"
                               value="{{ old('no_telepon', $dokter->no_telepon) }}">
                        @error('no_telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-envelope me-1 text-warning"></i> Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $dokter->email) }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt me-1 text-warning"></i> Alamat</label>
                        <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                                  rows="3">{{ old('alamat', $dokter->alamat) }}</textarea>
                        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label><i class="fas fa-toggle-on me-1 text-warning"></i> Status</label>
                        <select name="status" class="form-control">
                            <option value="aktif" {{ $dokter->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ $dokter->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="mt-2">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save me-1"></i> Update
                </button>
                <a href="{{ route('dokter.index') }}" class="btn btn-secondary ml-2">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection