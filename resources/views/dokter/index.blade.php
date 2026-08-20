@extends('layouts.app')
@section('title', 'Data Dokter')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center"
         style="background:linear-gradient(90deg,#4e73df,#667eea)">
        <h3 class="card-title text-white"><i class="fas fa-user-md me-2"></i> Daftar Dokter</h3>
        <a href="{{ route('dokter.create') }}" class="btn btn-light btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah Dokter
        </a>
    </div>
    <div class="card-body">
        <table class="table table-hover table-bordered">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama</th>
                    <th>Spesialisasi</th>
                    <th>No. Telepon</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dokters as $index => $dokter)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><i class="fas fa-user-circle text-primary me-1"></i> {{ $dokter->nama }}</td>
                    <td><span class="badge badge-info">{{ $dokter->spesialisasi }}</span></td>
                    <td>{{ $dokter->no_telepon }}</td>
                    <td>{{ $dokter->email }}</td>
                    <td>
                        @if($dokter->status == 'aktif')
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('dokter.show', $dokter->id) }}" class="btn btn-info btn-xs">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('dokter.edit', $dokter->id) }}" class="btn btn-warning btn-xs">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('dokter.destroy', $dokter->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-xs"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data dokter</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection