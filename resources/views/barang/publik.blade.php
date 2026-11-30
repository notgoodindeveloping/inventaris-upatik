<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Inventaris - {{ $barang->kode_inventaris }} | UPA TIK</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('barang.scan') }}">
            <i class="bi bi-qr-code-scan me-2"></i>Inventaris UPA TIK
        </a>
        <div class="ms-auto d-flex gap-2">
            <a href="{{ route('barang.scan') }}" class="btn btn-light btn-sm">
                <i class="bi bi-camera me-1"></i> Scan Lagi
            </a>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-speedometer2 me-1"></i> Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login Admin
                </a>
            @endauth
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            {{-- Panel Pintasan Khusus Admin / Superadmin yang Sedang Login --}}
            @auth
                <div class="alert alert-primary border-primary d-flex flex-wrap align-items-center justify-content-between gap-2 shadow-sm">
                    <div>
                        <i class="bi bi-shield-check me-1"></i>
                        Login sebagai <strong>{{ auth()->user()->nama_lengkap }}</strong> ({{ ucfirst(auth()->user()->role) }})
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square me-1"></i> Edit Barang
                        </a>
                        <a href="{{ route('barang.show', $barang) }}" class="btn btn-info text-white btn-sm">
                            <i class="bi bi-qr-code me-1"></i> Detail & QR Admin
                        </a>
                        <a href="{{ route('barang.cetak-qr', $barang) }}" target="_blank" class="btn btn-secondary btn-sm">
                            <i class="bi bi-printer me-1"></i> Cetak Label
                        </a>
                    </div>
                </div>
            @endauth

            {{-- Kartu Utama Informasi Barang --}}
            <div class="card shadow-sm border-0 overflow-hidden mb-4">
                <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <span class="badge text-bg-dark font-monospace fs-6">{{ $barang->kode_inventaris }}</span>
                        <span class="text-muted small ms-2">{{ $barang->kategori->nama_kategori ?? 'Tanpa Kategori' }}</span>
                    </div>
                    <div>
                        @php
                            $statusClass = match ($barang->status) {
                                'Tersedia' => 'text-bg-success',
                                'Dipinjam' => 'text-bg-info',
                                'Diperbaiki' => 'text-bg-warning',
                                'Dihapuskan' => 'text-bg-danger',
                                default => 'text-bg-secondary',
                            };
                        @endphp
                        <span class="badge {{ $statusClass }} fs-6 px-3 py-2">
                            <i class="bi bi-info-circle me-1"></i>{{ $barang->status }}
                        </span>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row g-4 align-items-center">
                        {{-- Foto Perangkat --}}
                        <div class="col-md-5 text-center">
                            @if ($barang->foto)
                                <img src="{{ asset('storage/' . $barang->foto) }}"
                                     alt="{{ $barang->nama_barang }}"
                                     class="img-fluid rounded border shadow-sm"
                                     style="max-height: 250px; object-fit: contain;">
                            @else
                                <div class="py-5 px-3 bg-body-secondary rounded border text-secondary">
                                    <i class="bi bi-box-seam fs-1 d-block mb-2"></i>
                                    <span class="small">Tidak ada foto perangkat</span>
                                </div>
                            @endif
                        </div>

                        {{-- Spesifikasi Perangkat --}}
                        <div class="col-md-7">
                            <h4 class="fw-bold mb-1">{{ $barang->nama_barang }}</h4>
                            <p class="text-muted mb-3">{{ $barang->merek }} &mdash; {{ $barang->tipe_model }}</p>

                            <table class="table table-sm table-borderless mb-0">
                                <tbody>
                                    <tr>
                                        <td class="text-muted" style="width: 40%;">Kondisi Fisik</td>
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
                                        <td class="text-muted">Nomor Seri (SN)</td>
                                        <td class="fw-semibold"><code>{{ $barang->nomor_seri ?? '-' }}</code></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Tahun / Tgl Beli</td>
                                        <td>{{ $barang->tanggal_pembelian?->format('d M Y') ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Lokasi / Keterangan</td>
                                        <td>{{ $barang->keterangan ?: '-' }}</td>
                                    </tr>

                                    {{-- Informasi Internal Tambahan Hanya Jika Admin Login --}}
                                    @auth
                                        <tr>
                                            <td class="text-muted">Supplier</td>
                                            <td>{{ $barang->supplier->nama_supplier ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Harga Pembelian</td>
                                            <td class="fw-semibold">Rp {{ number_format((float) $barang->harga_pembelian, 0, ',', '.') }}</td>
                                        </tr>
                                    @endauth
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Riwayat Perawatan Singkat --}}
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-tools me-2 text-warning"></i>Riwayat Pemeliharaan & Perbaikan
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis Perawatan</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($barang->riwayatPerawatan as $riwayat)
                                    <tr>
                                        <td class="text-nowrap">{{ $riwayat->tanggal_perawatan?->format('d M Y') }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $riwayat->jenis_perawatan }}</div>
                                            <small class="text-muted">{{ $riwayat->deskripsi }}</small>
                                        </td>
                                        <td class="text-center">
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
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3 small">
                                            Belum ada catatan perawatan pada perangkat ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>