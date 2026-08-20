@extends('layouts.app')
@section('title', 'Edit Pasien')
@section('content')
<div class="card">
    <div class="card-header" style="background:linear-gradient(90deg,#f6c23e,#e0a800)">
        <h3 class="card-title text-white"><i class="fas fa-edit me-2"></i> Edit Data Pasien</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('pasien.update', $pasien->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label><i class="fas fa-id-card me-1 text-warning"></i> No. Rekam Medis</label>
                        <input type="text" name="no_rm" class="form-control @error('no_rm') is-invalid @enderror"
                               value="{{ old('no_rm', $pasien->no_rm) }}">
                        @error('no_rm')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="form-group">
                        <label><i class="fas fa-user me-1 text-warning"></i> Nama Pasien</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $pasien->nama) }}">
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label><i class="fas fa-venus-mars me-1 text-warning"></i> Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control">
                            <option value="Laki-laki" {{ $pasien->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ $pasien->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label><i class="fas fa-birthday-cake me-1 text-warning"></i> Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control"
                               value="{{ old('tanggal_lahir', $pasien->tanggal_lahir) }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label><i class="fas fa-phone me-1 text-warning"></i> No. Telepon</label>
                        <input type="text" name="no_telepon" class="form-control"
                               value="{{ old('no_telepon', $pasien->no_telepon) }}">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt me-1 text-warning"></i> Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $pasien->alamat) }}</textarea>
                    </div>
                </div>
            </div>
            <div class="mt-2">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save me-1"></i> Update
                </button>
                <a href="{{ route('pasien.index') }}" class="btn btn-secondary ml-2">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection