@extends('layouts.app')

@section('title', 'Tambah Barang Inventaris')
@section('header', 'Tambah Barang & Generate QR')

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

    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h3 class="card-title mb-0"><i class="bi bi-plus-circle-fill me-2"></i>Formulir Data Barang Baru</h3>
            <a href="{{ route('barang.index') }}" class="btn btn-secondary btn-sm ms-auto">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="row g-3">
                    <!-- Kolom Kiri: Identitas & Spesifikasi Perangkat -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="kode_inventaris" class="form-label">Kode Inventaris <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="kode_inventaris"
                                   id="kode_inventaris"
                                   class="form-control @error('kode_inventaris') is-invalid @enderror"
                                   value="{{ old('kode_inventaris', 'INV-TIK-' . date('Y') . '-') }}"
                                   maxlength="50"
                                   placeholder="Contoh: INV-TIK-2026-002"
                                   required>
                            <div class="form-text">Kode unik ini akan otomatis diubah menjadi payload QR Code.</div>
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
                                   value="{{ old('nama_barang') }}"
                                   maxlength="150"
                                   placeholder="Contoh: Access Point Ubiquiti UniFi U6 Pro"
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
                                        <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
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
                                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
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
                                       value="{{ old('merek') }}"
                                       maxlength="100"
                                       placeholder="Contoh: Ubiquiti / Cisco / Dell"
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
                                       value="{{ old('tipe_model') }}"
                                       maxlength="100"
                                       placeholder="Contoh: U6-Pro / Latitude 5430"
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
                                   value="{{ old('nomor_seri') }}"
                                   maxlength="100"
                                   placeholder="Contoh: SN-UBNT-20268812">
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
                                       value="{{ old('tanggal_pembelian', date('Y-m-d')) }}"
                                       required>
                                @error('tanggal_pembelian')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                            <label for="harga_pembelian_display" class="form-label">Harga Pembelian (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text"
                                    id="harga_pembelian_display"
                                    inputmode="numeric"
                                    class="form-control @error('harga_pembelian') is-invalid @enderror"
                                    value="{{ old('harga_pembelian') !== null && old('harga_pembelian') !== '' ? number_format((float) old('harga_pembelian'), 0, ',', '.') : '' }}"
                                    placeholder="Contoh: 2.500.000"
                                    required>
                                <input type="hidden"
                                    name="harga_pembelian"
                                    id="harga_pembelian"
                                    value="{{ old('harga_pembelian') }}">
                                @error('harga_pembelian')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">Ketik angka saja, titik ribuan otomatis muncul.</div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label for="kondisi" class="form-label">Kondisi Fisik <span class="text-danger">*</span></label>
                                <select name="kondisi"
                                        id="kondisi"
                                        class="form-select @error('kondisi') is-invalid @enderror"
                                        required>
                                    @foreach (['Baik', 'Rusak Ringan', 'Rusak Berat'] as $kondisiOption)
                                        <option value="{{ $kondisiOption }}" {{ old('kondisi', 'Baik') === $kondisiOption ? 'selected' : '' }}>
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
                                    @foreach (['Tersedia', 'Dipinjam', 'Diperbaiki', 'Dihapuskan'] as $statusOption)
                                        <option value="{{ $statusOption }}" {{ old('status', 'Tersedia') === $statusOption ? 'selected' : '' }}>
                                            {{ $statusOption }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto Barang <small class="text-muted">(JPG, PNG, WEBP, Maks. 2MB)</small></label>
                            <input type="file"
                                   name="foto"
                                   id="foto"
                                   class="form-control @error('foto') is-invalid @enderror"
                                   accept="image/jpeg,image/png,image/webp"
                                   onchange="previewFoto(event)">
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="mt-2 d-none" id="preview-wrapper">
                                <img id="foto-preview" src="#" alt="Pratinjau Foto" class="rounded border" style="max-height: 120px;">
                            </div>
                        </div>

                        <div class="mb-0">
                            <label for="keterangan" class="form-label">Keterangan / Lokasi Penempatan <small class="text-muted">(Opsional)</small></label>
                            <textarea name="keterangan"
                                      id="keterangan"
                                      rows="3"
                                      class="form-control @error('keterangan') is-invalid @enderror"
                                      placeholder="Contoh: Terpasang di Ruang Server Lantai 2 UPA TIK">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-qr-code me-1"></i> Simpan & Generate QR Code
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

    const hargaDisplay = document.getElementById('harga_pembelian_display');
    const hargaHidden = document.getElementById('harga_pembelian');

    function formatRibuan(nilai) {
        const angkaMurni = nilai.replace(/\D/g, '');
        hargaHidden.value = angkaMurni;
        return angkaMurni.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    if (hargaDisplay) {
        hargaDisplay.addEventListener('input', function () {
            this.value = formatRibuan(this.value);
        });
    }
</script>
@endpush