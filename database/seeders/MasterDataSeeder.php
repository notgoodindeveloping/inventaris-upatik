<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriJaringan = Kategori::updateOrCreate(
            ['nama_kategori' => 'Perangkat Jaringan'],
            ['deskripsi' => 'Router, Switch, Access Point, dan perangkat infrastruktur jaringan UPA TIK.']
        );

        Kategori::updateOrCreate(
            ['nama_kategori' => 'Komputer & Laptop'],
            ['deskripsi' => 'PC Desktop, Laptop operasional, dan perangkat komputasi laboratorium.']
        );

        $supplier = Supplier::updateOrCreate(
            ['nama_supplier' => 'PT Mitra Teknologi Nusantara'],
            [
                'nomor_telepon' => '081234567890',
                'email' => 'sales@mitrateknologi.test',
                'alamat' => 'Jl. Ahmad Yani, Pontianak',
            ]
        );

        $admin = User::where('username', 'admin')->first();

        Barang::updateOrCreate(
            ['kode_inventaris' => 'INV-TIK-2026-001'],
            [
                'qr_code' => 'INV-TIK-2026-001',
                'nama_barang' => 'Router MikroTik CCR2004',
                'kategori_id' => $kategoriJaringan->id,
                'supplier_id' => $supplier->id,
                'user_id' => $admin?->id,
                'merek' => 'MikroTik',
                'tipe_model' => 'CCR2004-1G-12S+2XS',
                'nomor_seri' => 'SN-MTK-998877',
                'tanggal_pembelian' => '2026-01-15',
                'harga_pembelian' => 9500000.00,
                'kondisi' => 'Baik',
                'status' => 'Tersedia',
                'foto' => null,
                'keterangan' => 'Router inti rak server UPA TIK',
            ]
        );
    }
}