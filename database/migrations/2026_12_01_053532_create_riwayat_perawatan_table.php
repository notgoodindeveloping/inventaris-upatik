<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_perawatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('barang')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->date('tanggal_perawatan');
            $table->string('jenis_perawatan', 100);
            $table->decimal('biaya', 15, 2)->default(0);
            $table->enum('status_pengerjaan', ['Menunggu', 'Proses', 'Selesai'])->default('Menunggu');
            $table->text('deskripsi');
            $table->timestamps();

            $table->index('tanggal_perawatan', 'idx_perawatan_tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_perawatan');
    }
};