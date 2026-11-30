@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard Inventaris UPA TIK')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-primary shadow-sm">
                    <i class="bi bi-box-seam-fill"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Barang</span>
                    <span class="info-box-number">{{ $totalBarang }}</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-success shadow-sm">
                    <i class="bi bi-check-circle-fill"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Barang Tersedia</span>
                    <span class="info-box-number">{{ $barangTersedia }}</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-warning shadow-sm">
                    <i class="bi bi-tools"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Sedang Diperbaiki</span>
                    <span class="info-box-number">{{ $barangDiperbaiki }}</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box shadow-sm">
                <span class="info-box-icon text-bg-info shadow-sm">
                    <i class="bi bi-tags-fill"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Kategori</span>
                    <span class="info-box-number">{{ $totalKategori }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header">
            <h3 class="card-title"><i class="bi bi-lightning-charge-fill me-2"></i>Pintasan Cepat</h3>
        </div>
        <div class="card-body d-flex flex-wrap gap-2">
            <a href="{{ route('barang.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Tambah Barang & Generate QR
            </a>
            <a href="{{ route('barang.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-list-ul me-1"></i> Lihat Daftar Barang
            </a>
            <a href="{{ route('barang.scan') }}" class="btn btn-success">
                <i class="bi bi-qr-code-scan me-1"></i> Buka Scanner QR Code
            </a>
            @if (auth()->user()->role === 'superadmin')
                <a href="{{ route('admin.users.index') }}" class="btn btn-dark">
                    <i class="bi bi-people-fill me-1"></i> Kelola Akun Admin
                </a>
            @endif
        </div>
    </div>
@endsection