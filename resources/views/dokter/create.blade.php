@extends('layouts.app')
@section('title', 'Tambah Dokter')
@section('content')
<div class="card">
    <div class="card-header" style="background:linear-gradient(90deg,#4e73df,#667eea)">
        <h3 class="card-title text-white"><i class="fas fa-user-md me-2"></i> Tambah Data Dokter</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('dokter.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-user me-1 text-primary"></i> Nama Dokter</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama') }}" placeholder="Masukkan nama dokter">
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-stethoscope me-1 text-primary"></i> Spesialisasi</label>
                        <input type="text" name="spesialisasi" class="form-control @error('spesialisasi') is-invalid @enderror"
                               value="{{ old('spesialisasi') }}" placeholder="Contoh: Dokter Umum, Spesialis Anak">
                        @error('spesialisasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-phone me-1 text-primary"></i> No. Telepon</label>
                        <input type="text" name="no_telepon" class="form-control @error('no_telepon') is-invalid @enderror"
                               value="{{ old('no_telepon') }}" placeholder="Contoh: 08123456789">
                        @error('no_telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><i class="fas fa-envelope me-1 text-primary"></i> Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="Contoh: dokter@klinik.com">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt me-1 text-primary"></i> Alamat</label>
                        <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                                  rows="3" placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label><i class="fas fa-toggle-on me-1 text-primary"></i> Status</label>
                        <select name="status" class="form-control @error('status') is-invalid @enderror">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="mt-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
                <a href="{{ route('dokter.index') }}" class="btn btn-secondary ml-2">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection