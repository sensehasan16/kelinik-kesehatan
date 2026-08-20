@extends('layouts.app')
@section('title', 'Data Pasien')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center"
         style="background:linear-gradient(90deg,#1cc88a,#17a673)">
        <h3 class="card-title text-white"><i class="fas fa-procedures me-2"></i> Daftar Pasien</h3>
        <a href="{{ route('pasien.create') }}" class="btn btn-light btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah Pasien
        </a>
    </div>
    <div class="card-body">
        <table class="table table-hover table-bordered">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>No. RM</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>Tanggal Lahir</th>
                    <th>No. Telepon</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pasiens as $index => $pasien)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><span class="badge badge-primary">{{ $pasien->no_rm }}</span></td>
                    <td>{{ $pasien->nama }}</td>
                    <td>
                        @if($pasien->jenis_kelamin == 'Laki-laki')
                            <i class="fas fa-mars text-primary"></i> Laki-laki
                        @else
                            <i class="fas fa-venus text-danger"></i> Perempuan
                        @endif
                    </td>
                    <td>{{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->format('d/m/Y') }}</td>
                    <td>{{ $pasien->no_telepon }}</td>
                    <td class="text-center">
                        <a href="{{ route('pasien.show', $pasien->id) }}" class="btn btn-info btn-xs">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('pasien.edit', $pasien->id) }}" class="btn btn-warning btn-xs">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('pasien.destroy', $pasien->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data pasien</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection