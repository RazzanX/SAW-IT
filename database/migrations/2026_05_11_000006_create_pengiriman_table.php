<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengiriman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gudang_asal_id')->constrained('gudangs')->onDelete('cascade');
            $table->foreignId('pabrik_tujuan_id')->constrained('pabriks')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nama_barang')->default('Sawit');
            $table->decimal('jumlah_kg', 12, 2);
            $table->date('tanggal_kirim');
            $table->string('nama_supir');
            $table->enum('status', ['pending', 'dikirim', 'diterima'])->default('pending');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengiriman');
    }
};
