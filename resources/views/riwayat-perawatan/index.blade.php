@extends('layouts.app')

@section('title', 'Riwayat Perawatan Barang')
@section('header', 'Riwayat Perawatan & Perbaikan')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card card-outline card-warning shadow-sm">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h3 class="card-title mb-0"><i class="bi bi-tools me-2"></i>Log Pemeliharaan Perangkat</h3>
            <button type="button" class="btn btn-primary btn-sm ms-auto" data-bs-toggle="modal" data-bs-target="#modalTambahPerawatan">
                <i class="bi bi-plus-lg me-1"></i> Catat Perawatan
            </button>
        </div>

        <div class="card-body border-bottom bg-light">
            <form action="{{ route('riwayat-perawatan.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small text-muted mb-1">Cari Perawatan / Barang</label>
                    <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Kode inventaris, nama barang, atau jenis perawatan...">
                </div>
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">Status Pengerjaan</label>
                    <select name="status_pengerjaan" class="form-select form-select-sm">
                        <option value="">-- Semua Status --</option>
                        @foreach (['Menunggu', 'Proses', 'Selesai'] as $st)
                            <option value="{{ $st }}" {{ request('status_pengerjaan') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-search me-1"></i> Filter
                    </button>
                    @if (request()->hasAny(['search', 'status_pengerjaan']))
                        <a href="{{ route('riwayat-perawatan.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;" class="text-center">No</th>
                        <th>Tanggal</th>
                        <th>Barang Inventaris</th>
                        <th>Jenis & Deskripsi Perawatan</th>
                        <th>Biaya</th>
                        <th class="text-center">Status</th>
                        <th>Petugas</th>
                        <th style="width: 130px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayats as $index => $riwayat)
                        <tr>
                            <td class="text-center">{{ $riwayats->firstItem() + $index }}</td>
                            <td class="text-nowrap">{{ $riwayat->tanggal_perawatan?->format('d M Y') }}</td>
                            <td>
                                <span class="badge text-bg-dark font-monospace">{{ $riwayat->barang->kode_inventaris ?? '-' }}</span>
                                <div class="fw-semibold">{{ $riwayat->barang->nama_barang ?? '-' }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $riwayat->jenis_perawatan }}</div>
                                <small class="text-muted">{{ $riwayat->deskripsi }}</small>
                            </td>
                            <td class="text-nowrap">Rp {{ number_format((float) $riwayat->biaya, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @php
                                    $badgeClass = match ($riwayat->status_pengerjaan) {
                                        'Menunggu' => 'text-bg-secondary',
                                        'Proses' => 'text-bg-warning',
                                        'Selesai' => 'text-bg-success',
                                        default => 'text-bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $riwayat->status_pengerjaan }}</span>
                            </td>
                            <td>{{ $riwayat->user->nama_lengkap ?? '-' }}</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditPerawatan{{ $riwayat->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ route('riwayat-perawatan.destroy', $riwayat) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus catatan perawatan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">Belum ada catatan riwayat perawatan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($riwayats->hasPages())
            <div class="card-footer clearfix">{{ $riwayats->links() }}</div>
        @endif
    </div>

    <!-- Modal Edit Perawatan -->
    @foreach ($riwayats as $riwayat)
        <div class="modal fade" id="modalEditPerawatan{{ $riwayat->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('riwayat-perawatan.update', $riwayat) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Riwayat Perawatan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                                <select name="barang_id" class="form-select" required>
                                    @foreach ($barangs as $barang)
                                        <option value="{{ $barang->id }}" {{ $riwayat->barang_id == $barang->id ? 'selected' : '' }}>
                                            {{ $barang->kode_inventaris }} - {{ $barang->nama_barang }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Perawatan <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_perawatan" class="form-control" value="{{ $riwayat->tanggal_perawatan?->format('Y-m-d') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Status Pengerjaan <span class="text-danger">*</span></label>
                                    <select name="status_pengerjaan" class="form-select" required>
                                        @foreach (['Menunggu', 'Proses', 'Selesai'] as $st)
                                            <option value="{{ $st }}" {{ $riwayat->status_pengerjaan === $st ? 'selected' : '' }}>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-7">
                                    <label class="form-label">Jenis Perawatan <span class="text-danger">*</span></label>
                                    <input type="text" name="jenis_perawatan" class="form-control" value="{{ $riwayat->jenis_perawatan }}" maxlength="100" required>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">Biaya (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" name="biaya" class="form-control" value="{{ (int) $riwayat->biaya }}" min="0" step="1" required>
                                </div>
                            </div>
                            <div class="mb-0">
                                <label class="form-label">Deskripsi Pekerjaan <span class="text-danger">*</span></label>
                                <textarea name="deskripsi" rows="3" class="form-control" required>{{ $riwayat->deskripsi }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Modal Tambah Perawatan -->
    <div class="modal fade" id="modalTambahPerawatan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('riwayat-perawatan.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Catat Riwayat Perawatan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                            <select name="barang_id" class="form-select" required>
                                <option value="">-- Pilih Perangkat --</option>
                                @foreach ($barangs as $barang)
                                    <option value="{{ $barang->id }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                                        {{ $barang->kode_inventaris }} - {{ $barang->nama_barang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Perawatan <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_perawatan" class="form-control" value="{{ old('tanggal_perawatan', date('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status Pengerjaan <span class="text-danger">*</span></label>
                                <select name="status_pengerjaan" class="form-select" required>
                                    @foreach (['Menunggu', 'Proses', 'Selesai'] as $st)
                                        <option value="{{ $st }}" {{ old('status_pengerjaan', 'Proses') === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-7">
                                <label class="form-label">Jenis Perawatan <span class="text-danger">*</span></label>
                                <input type="text" name="jenis_perawatan" class="form-control" value="{{ old('jenis_perawatan') }}" maxlength="100" placeholder="Contoh: Ganti Power Supply" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Biaya (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="biaya" class="form-control" value="{{ old('biaya', 0) }}" min="0" step="1" placeholder="Contoh: 350000" required>
                            </div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Deskripsi Pekerjaan <span class="text-danger">*</span></label>
                            <textarea name="deskripsi" rows="3" class="form-control" placeholder="Rincian kerusakan dan tindakan perbaikan..." required>{{ old('deskripsi') }}</textarea>
                        </div>
                        <div class="form-text mt-2">
                            Status <strong>Proses</strong> otomatis mengubah status barang menjadi <em>Diperbaiki</em>, dan <strong>Selesai</strong> mengembalikannya menjadi <em>Tersedia</em>.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Catatan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection