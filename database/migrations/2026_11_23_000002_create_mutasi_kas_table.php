<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('mutasi_kas')) {
            Schema::create('mutasi_kas', function (Blueprint $table): void {
                $table->char('id', 26)->primary();
                $table->char('shift_kasir_id', 26)->nullable();
                $table->char('kasir_id', 26);
                $table->string('jenis', 20); // masuk, keluar
                $table->string('kategori', 100); // Beli es batu, Tambahan pecahan, Modal awal, dll
                $table->bigInteger('nominal');
                $table->text('keterangan')->nullable();
                $table->timestamps();

                $table->foreign('shift_kasir_id')->references('id')->on('shift_kasir')->cascadeOnDelete();
                $table->foreign('kasir_id')->references('id')->on('users')->cascadeOnDelete();
                $table->index(['shift_kasir_id', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mutasi_kas');
    }
};
