@extends('layouts.app')

@section('title', 'Dashboard Superadmin')
@section('header', 'Dashboard Superadmin')

@section('content')
    <div class="col-lg-4 col-md-6 mb-3">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>{{ \App\Models\User::whereHasRole('admin')->count() }}</h3>
                    <p>Total User Admin</p>
                </div>
                <i class="small-box-icon bi bi-people-fill"></i>
                <a href="{{ route('superadmin.users.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    Kelola Pengguna <i class="bi bi-arrow-right-circle"></i>
                </a>
            </div>  
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="small-box text-bg-danger">
                <div class="inner">
                    <h3>{{ \App\Models\Role::count() }}</h3>
                    <p>Role Sistem (Laratrust)</p>
                </div>
                <i class="small-box-icon bi bi-shield-check"></i>
                <a href="#" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    Kelola Hak Akses <i class="bi bi-arrow-right-circle"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-4 col-md-12 mb-3">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>Aktif</h3>
                    <p>Status Sesi Superadmin</p>
                </div>
                <i class="small-box-icon bi bi-check-circle-fill"></i>
                <span class="small-box-footer">
                    Login sebagai {{ auth()->user()->username }}
                </span>
            </div>
        </div>
    </div>

    <div class="card card-outline card-danger shadow-sm">
        <div class="card-header">
            <h3 class="card-title"><i class="bi bi-person-badge me-2"></i>Panel Kontrol Superadmin</h3>
        </div>
        <div class="card-body">
            <p class="mb-2">Selamat datang kembali, <strong>{{ auth()->user()->name }}</strong>.</p>
            <p class="text-secondary mb-0">Anda memiliki otoritas penuh untuk mengelola akun admin, konfigurasi role, dan pengaturan sistem utama.</p>
        </div>
    </div>
@endsection