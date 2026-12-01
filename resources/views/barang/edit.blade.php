@extends('layouts.app')

@section('title', 'Edit Barang - ' . $barang->kode_inventaris)
@section('header', 'Edit Data Barang Inventaris')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Periksa kembali isian formulir berikut:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card card-outline card-warning shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h3 class="card-title mb-0">
                <i class="bi bi-pencil-square me-2"></i>Perbarui Data: <strong>{{ $barang->nama_barang }}</strong>
            </h3>
            <a href="{{ route('barang.show', $barang) }}" class="btn btn-secondary btn-sm ms-auto">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Detail
            </a>
        </div>

        <form action="{{ route('barang.update', $barang) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="row g-3">
                    <!-- Kolom Kiri: Identitas & Spesifikasi Perangkat -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="kode_inventaris" class="form-label">Kode Inventaris <span class="text-danger">*</span></label>
                            <input type="text"
                                id="kode_inventaris"
                                class="form-control bg-light"
                                value="{{ $barang->kode_inventaris }}"
                                readonly>
                            <div class="form-text">Kode inventaris dikunci agar label QR fisik yang sudah dicetak tetap valid.</div>
                            @error('kode_inventaris')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="nama_barang"
                                   id="nama_barang"
                                   class="form-control @error('nama_barang') is-invalid @enderror"
                                   value="{{ old('nama_barang', $barang->nama_barang) }}"
                                   maxlength="150"
                                   required>
                            @error('nama_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label for="kategori_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select name="kategori_id"
                                        id="kategori_id"
                                        class="form-select @error('kategori_id') is-invalid @enderror"
                                        required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" {{ old('kategori_id', $barang->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kategori_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="supplier_id" class="form-label">Supplier <small class="text-muted">(Opsional)</small></label>
                                <select name="supplier_id"
                                        id="supplier_id"
                                        class="form-select @error('supplier_id') is-invalid @enderror">
                                    <option value="">-- Tanpa Supplier --</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ old('supplier_id', $barang->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->nama_supplier }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('supplier_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label for="merek" class="form-label">Merek <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="merek"
                                       id="merek"
                                       class="form-control @error('merek') is-invalid @enderror"
                                       value="{{ old('merek', $barang->merek) }}"
                                       maxlength="100"
                                       required>
                                @error('merek')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="tipe_model" class="form-label">Tipe / Model <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="tipe_model"
                                       id="tipe_model"
                                       class="form-control @error('tipe_model') is-invalid @enderror"
                                       value="{{ old('tipe_model', $barang->tipe_model) }}"
                                       maxlength="100"
                                       required>
                                @error('tipe_model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-0">
                            <label for="nomor_seri" class="form-label">Nomor Seri (Serial Number) <small class="text-muted">(Opsional)</small></label>
                            <input type="text"
                                   name="nomor_seri"
                                   id="nomor_seri"
                                   class="form-control @error('nomor_seri') is-invalid @enderror"
                                   value="{{ old('nomor_seri', $barang->nomor_seri) }}"
                                   maxlength="100">
                            @error('nomor_seri')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Kolom Kanan: Pembelian, Kondisi, Status & Foto -->
                    <div class="col-md-6">
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label for="tanggal_pembelian" class="form-label">Tanggal Pembelian <span class="text-danger">*</span></label>
                                <input type="date"
                                       name="tanggal_pembelian"
                                       id="tanggal_pembelian"
                                       class="form-control @error('tanggal_pembelian') is-invalid @enderror"
                                       value="{{ old('tanggal_pembelian', $barang->tanggal_pembelian?->format('Y-m-d')) }}"
                                       required>
                                @error('tanggal_pembelian')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="harga_pembelian" class="form-label">Harga Pembelian (Rp) <span class="text-danger">*</span></label>
                                <input type="number"
                                       name="harga_pembelian"
                                       id="harga_pembelian"
                                       class="form-control @error('harga_pembelian') is-invalid @enderror"
                                       value="{{ old('harga_pembelian', $barang->harga_pembelian) }}"
                                       min="0"
                                       step="0.01"
                                       required>
                                @error('harga_pembelian')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label for="kondisi" class="form-label">Kondisi Fisik <span class="text-danger">*</span></label>
                                <select name="kondisi"
                                        id="kondisi"
                                        class="form-select @error('kondisi') is-invalid @enderror"
                                        required>
                                    @foreach (['Baik', 'Rusak Ringan', 'Rusak Berat'] as $kondisiOption)
                                        <option value="{{ $kondisiOption }}" {{ old('kondisi', $barang->kondisi) === $kondisiOption ? 'selected' : '' }}>
                                            {{ $kondisiOption }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kondisi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="status" class="form-label">Status Ketersediaan <span class="text-danger">*</span></label>
                                <select name="status"
                                        id="status"
                                        class="form-select @error('status') is-invalid @enderror"
                                        required>
                                    @foreach (['Tersedia', 'Dipinjam', 'Dihapuskan'] as $statusOption)
                                        <option value="{{ $statusOption }}" {{ old('status', $barang->status) === $statusOption ? 'selected' : '' }}>
                                            {{ $statusOption }}
                                        </option>
                                    @endforeach
                                    @if ($barang->status === 'Diperbaiki')
                                        <option value="Diperbaiki" selected>Diperbaiki (Otomatis dari Riwayat Perawatan)</option>
                                    @endif
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Ganti Foto Barang <small class="text-muted">(Kosongkan jika tidak diganti)</small></label>
                            <input type="file"
                                   name="foto"
                                   id="foto"
                                   class="form-control @error('foto') is-invalid @enderror"
                                   accept="image/jpeg,image/png,image/webp"
                                   onchange="previewFoto(event)">
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="mt-2 d-flex align-items-center gap-3">
                                @if ($barang->foto)
                                    <div>
                                        <div class="small text-muted mb-1">Foto saat ini:</div>
                                        <img src="{{ asset('storage/' . $barang->foto) }}"
                                             alt="{{ $barang->nama_barang }}"
                                             class="rounded border"
                                             style="max-height: 100px;">
                                    </div>
                                @endif
                                <div class="d-none" id="preview-wrapper">
                                    <div class="small text-primary mb-1">Foto baru:</div>
                                    <img id="foto-preview" src="#" alt="Pratinjau Foto Baru" class="rounded border" style="max-height: 100px;">
                                </div>
                            </div>
                        </div>

                        <div class="mb-0">
                            <label for="keterangan" class="form-label">Keterangan / Lokasi Penempatan <small class="text-muted">(Opsional)</small></label>
                            <textarea name="keterangan"
                                      id="keterangan"
                                      rows="3"
                                      class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $barang->keterangan) }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('barang.show', $barang) }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function previewFoto(event) {
        const wrapper = document.getElementById('preview-wrapper');
        const preview = document.getElementById('foto-preview');
        const file = event.target.files[0];

        if (file) {
            preview.src = URL.createObjectURL(file);
            wrapper.classList.remove('d-none');
        } else {
            wrapper.classList.add('d-none');
        }
    }
</script>
@endpush