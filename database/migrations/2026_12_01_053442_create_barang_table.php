<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('kode_inventaris', 50)->unique();
            $table->string('nama_barang', 150);
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('supplier_id')->nullable()->constrained('supplier')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->string('merek', 100);
            $table->string('tipe_model', 100);
            $table->string('nomor_seri', 100)->nullable();
            $table->date('tanggal_pembelian');
            $table->decimal('harga_pembelian', 15, 2)->default(0);
            $table->enum('kondisi', ['Baik', 'Rusak Ringan', 'Rusak Berat'])->default('Baik');
            $table->enum('status', ['Tersedia', 'Dipinjam', 'Diperbaiki', 'Dihapuskan'])->default('Tersedia');
            $table->string('foto', 255)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index('nama_barang', 'idx_barang_nama');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};