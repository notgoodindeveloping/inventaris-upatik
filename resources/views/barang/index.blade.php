@extends('layouts.app')

@section('title', 'Daftar Barang Inventaris')
@section('header', 'Daftar Barang & QR Code')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h3 class="card-title mb-0">
                <i class="bi bi-box-seam-fill me-2"></i>Data Inventaris UPA TIK
            </h3>
            <div class="ms-auto d-flex gap-2">
                <a href="{{ route('barang.scan') }}" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-qr-code-scan me-1"></i> Scan QR
                </a>
                <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Barang
                </a>
            </div>
        </div>

        <div class="card-body border-bottom bg-light">
            <form action="{{ route('barang.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="search" class="form-label small text-muted mb-1">Cari Barang</label>
                    <input type="text"
                           name="search"
                           id="search"
                           class="form-control form-control-sm"
                           value="{{ request('search') }}"
                           placeholder="Kode inventaris, nama, merek, atau nomor seri...">
                </div>

                <div class="col-md-3">
                    <label for="kategori_id" class="form-label small text-muted mb-1">Kategori</label>
                    <select name="kategori_id" id="kategori_id" class="form-select form-select-sm">
                        <option value="">-- Semua Kategori --</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="status" class="form-label small text-muted mb-1">Status</label>
                    <select name="status" id="status" class="form-select form-select-sm">
                        <option value="">-- Semua Status --</option>
                        @foreach (['Tersedia', 'Dipinjam', 'Diperbaiki', 'Dihapuskan'] as $statusOption)
                            <option value="{{ $statusOption }}" {{ request('status') === $statusOption ? 'selected' : '' }}>
                                {{ $statusOption }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-search me-1"></i> Filter
                    </button>
                    @if (request()->hasAny(['search', 'kategori_id', 'status']))
                        <a href="{{ route('barang.index') }}" class="btn btn-secondary btn-sm" title="Reset Filter">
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
                        <th style="width: 70px;" class="text-center">Foto</th>
                        <th>Kode Inventaris</th>
                        <th>Nama & Spesifikasi Barang</th>
                        <th>Kategori</th>
                        <th class="text-center">Kondisi</th>
                        <th class="text-center">Status</th>
                        <th style="width: 210px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangs as $index => $barang)
                        <tr>
                            <td class="text-center">{{ $barangs->firstItem() + $index }}</td>
                            <td class="text-center">
                                @if ($barang->foto)
                                    <img src="{{ asset('storage/' . $barang->foto) }}"
                                         alt="{{ $barang->nama_barang }}"
                                         class="rounded border object-fit-cover"
                                         style="width: 48px; height: 48px;">
                                @else
                                    <div class="rounded border bg-secondary-subtle text-secondary d-inline-flex align-items-center justify-content-center"
                                         style="width: 48px; height: 48px;">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge text-bg-dark font-monospace">{{ $barang->kode_inventaris }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $barang->nama_barang }}</div>
                                <small class="text-muted">
                                    {{ $barang->merek }} - {{ $barang->tipe_model }}
                                    @if ($barang->nomor_seri)
                                        &bull; SN: {{ $barang->nomor_seri }}
                                    @endif
                                </small>
                            </td>
                            <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                            <td class="text-center">
                                @php
                                    $kondisiClass = match ($barang->kondisi) {
                                        'Baik' => 'text-bg-success',
                                        'Rusak Ringan' => 'text-bg-warning',
                                        'Rusak Berat' => 'text-bg-danger',
                                        default => 'text-bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $kondisiClass }}">{{ $barang->kondisi }}</span>
                            </td>
                            <td class="text-center">
                                @php
                                    $statusClass = match ($barang->status) {
                                        'Tersedia' => 'text-bg-primary',
                                        'Dipinjam' => 'text-bg-info',
                                        'Diperbaiki' => 'text-bg-warning',
                                        'Dihapuskan' => 'text-bg-secondary',
                                        default => 'text-bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }}">{{ $barang->status }}</span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('barang.show', $barang) }}"
                                       class="btn btn-info text-white"
                                       title="Detail & Lihat QR">
                                        <i class="bi bi-qr-code"></i>
                                    </a>
                                    <a href="{{ route('barang.cetak-qr', $barang) }}"
                                       target="_blank"
                                       class="btn btn-secondary"
                                       title="Cetak Label QR">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                    <a href="{{ route('barang.edit', $barang) }}"
                                       class="btn btn-warning"
                                       title="Edit Barang">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('barang.destroy', $barang) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus barang {{ $barang->nama_barang }} ({{ $barang->kode_inventaris }})?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="Hapus Barang">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">
                                Belum ada data barang inventaris yang sesuai. Klik <strong>Tambah Barang</strong> untuk menambahkan perangkat baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($barangs->hasPages())
            <div class="card-footer clearfix">
                {{ $barangs->links() }}
            </div>
        @endif
    </div>
@endsection