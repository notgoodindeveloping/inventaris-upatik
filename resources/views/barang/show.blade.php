@extends('layouts.app')

@section('title', 'Detail Barang - ' . $barang->kode_inventaris)
@section('header', 'Detail Barang & QR Code')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-3">
        <!-- Kolom Kiri: Kartu QR Code & Foto Barang -->
        <div class="col-lg-4">
            <div class="card card-outline card-primary shadow-sm mb-3">
                <div class="card-header text-center">
                    <h3 class="card-title float-none mb-0">
                        <i class="bi bi-qr-code me-2"></i>Label QR Inventaris
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="d-inline-block p-3 bg-white border rounded shadow-sm mb-3">
                        {!! $qrSvg !!}
                    </div>
                    <div class="fw-bold font-monospace fs-5">{{ $barang->kode_inventaris }}</div>
                    <div class="text-muted small mb-3 text-break">{{ $barang->qr_code }}</div>

                    <div class="d-grid gap-2">
                        <a href="{{ route('barang.cetak-qr', $barang) }}" target="_blank" class="btn btn-primary">
                            <i class="bi bi-printer-fill me-1"></i> Cetak Label QR
                        </a>
                        <a href="{{ route('barang.publik', $barang->kode_inventaris) }}" target="_blank" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman Hasil Scan
                        </a>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="card-title mb-0"><i class="bi bi-image me-2"></i>Foto Perangkat</h3>
                </div>
                <div class="card-body text-center">
                    @if ($barang->foto)
                        <img src="{{ asset('storage/' . $barang->foto) }}"
                             alt="{{ $barang->nama_barang }}"
                             class="img-fluid rounded border"
                             style="max-height: 240px; object-fit: contain;">
                    @else
                        <div class="py-5 bg-light rounded border text-secondary">
                            <i class="bi bi-camera-video-off fs-1 d-block mb-2"></i>
                            <span class="small">Belum ada foto perangkat</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Spesifikasi Lengkap & Riwayat Perawatan -->
        <div class="col-lg-8">
            <div class="card card-outline card-info shadow-sm mb-3">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <h3 class="card-title mb-0">
                        <i class="bi bi-info-circle-fill me-2"></i>Informasi & Spesifikasi Barang
                    </h3>
                    <div class="ms-auto d-flex gap-2">
                        <a href="{{ route('barang.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                        <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square me-1"></i> Edit
                        </a>
                        <form action="{{ route('barang.destroy', $barang) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus barang {{ $barang->nama_barang }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card-body p-0">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th style="width: 32%;" class="bg-light">Kode Inventaris</th>
                                <td><span class="badge text-bg-dark font-monospace fs-6">{{ $barang->kode_inventaris }}</span></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Nama Barang</th>
                                <td class="fw-semibold">{{ $barang->nama_barang }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Kategori</th>
                                <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Supplier</th>
                                <td>{{ $barang->supplier->nama_supplier ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Merek & Tipe / Model</th>
                                <td>{{ $barang->merek }} &mdash; {{ $barang->tipe_model }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Nomor Seri (SN)</th>
                                <td><code>{{ $barang->nomor_seri ?? '-' }}</code></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tanggal Pembelian</th>
                                <td>{{ $barang->tanggal_pembelian?->format('d M Y') ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Harga Pembelian</th>
                                <td>Rp {{ number_format((float) $barang->harga_pembelian, 2, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Kondisi Fisik</th>
                                <td>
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
                            </tr>
                            <tr>
                                <th class="bg-light">Status Ketersediaan</th>
                                <td>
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
                            </tr>
                            <tr>
                                <th class="bg-light">Keterangan / Lokasi</th>
                                <td>{{ $barang->keterangan ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Diinput Oleh</th>
                                <td>
                                    {{ $barang->user->nama_lengkap ?? 'Sistem' }}
                                    <small class="text-muted">({{ $barang->created_at?->format('d M Y, H:i') }})</small>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tabel Riwayat Perawatan Barang -->
            <div class="card card-outline card-warning shadow-sm">
                <div class="card-header">
                    <h3 class="card-title mb-0"><i class="bi bi-tools me-2"></i>Riwayat Perawatan & Perbaikan</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis Perawatan</th>
                                <th>Biaya</th>
                                <th>Status</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($barang->riwayatPerawatan as $riwayat)
                                <tr>
                                    <td>{{ $riwayat->tanggal_perawatan?->format('d M Y') }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $riwayat->jenis_perawatan }}</div>
                                        <small class="text-muted">{{ $riwayat->deskripsi }}</small>
                                    </td>
                                    <td>Rp {{ number_format((float) $riwayat->biaya, 0, ',', '.') }}</td>
                                    <td>
                                        @php
                                            $pengerjaanClass = match ($riwayat->status_pengerjaan) {
                                                'Menunggu' => 'text-bg-secondary',
                                                'Proses' => 'text-bg-warning',
                                                'Selesai' => 'text-bg-success',
                                                default => 'text-bg-secondary',
                                            };
                                        @endphp
                                        <span class="badge {{ $pengerjaanClass }}">{{ $riwayat->status_pengerjaan }}</span>
                                    </td>
                                    <td>{{ $riwayat->user->nama_lengkap ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-secondary py-3">
                                        Belum ada catatan perawatan untuk barang ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection