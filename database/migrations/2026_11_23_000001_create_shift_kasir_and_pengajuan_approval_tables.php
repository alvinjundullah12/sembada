<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('shift_kasir')) {
            Schema::create('shift_kasir', function (Blueprint $table): void {
                $table->char('id', 26)->primary();
                $table->char('kasir_id', 26);
                $table->char('outlet_id', 26);
                $table->string('nama_shift', 60)->default('Shift Pagi');
                $table->dateTime('waktu_buka');
                $table->dateTime('waktu_tutup')->nullable();
                $table->bigInteger('modal_awal')->default(300000);
                $table->bigInteger('total_penjualan_sistem')->default(0);
                $table->bigInteger('total_tunai_sistem')->default(0);
                $table->bigInteger('total_qris_sistem')->default(0);
                $table->bigInteger('uang_fisik_disetor')->default(0);
                $table->bigInteger('selisih')->default(0); // uang_fisik_disetor - total_tunai_sistem
                $table->string('status', 25)->default('ditutup'); // buka, ditutup, diverifikasi
                $table->text('catatan')->nullable();
                $table->timestamps();

                $table->foreign('kasir_id')->references('id')->on('users')->cascadeOnDelete();
                $table->foreign('outlet_id')->references('id')->on('outlet')->cascadeOnDelete();
                $table->index(['outlet_id', 'waktu_buka']);
            });
        }

        if (!Schema::hasTable('pengajuan_approval')) {
            Schema::create('pengajuan_approval', function (Blueprint $table): void {
                $table->char('id', 26)->primary();
                $table->string('nomor_pengajuan', 40)->unique();
                $table->string('tipe', 30); // harga_menu, resep_bom, purchase_order
                $table->string('judul', 160);
                $table->char('diajukan_oleh', 26);
                $table->string('referensi_tipe', 40)->nullable();
                $table->string('referensi_id', 64)->nullable();
                $table->bigInteger('nominal')->default(0);
                $table->json('data_sebelum')->nullable();
                $table->json('data_sesudah')->nullable();
                $table->text('alasan')->nullable();
                $table->string('status', 25)->default('menunggu'); // menunggu, disetujui, ditolak
                $table->text('catatan_owner')->nullable();
                $table->char('diputuskan_oleh', 26)->nullable();
                $table->dateTime('diputuskan_pada')->nullable();
                $table->timestamps();

                $table->foreign('diajukan_oleh')->references('id')->on('users')->cascadeOnDelete();
                $table->foreign('diputuskan_oleh')->references('id')->on('users')->nullOnDelete();
                $table->index(['status', 'tipe']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_approval');
        Schema::dropIfExists('shift_kasir');
    }
};
