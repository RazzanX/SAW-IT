<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gudangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_gudang');
            $table->enum('tipe', ['transit', 'bahan_mentah', 'bahan_jadi']);
            $table->enum('subtipe', ['konsumsi', 'industri'])->nullable();
            $table->decimal('kapasitas_min_kg', 12, 2)->default(10000);
            $table->decimal('kapasitas_max_kg', 12, 2)->default(500000);
            $table->decimal('stok_saat_ini_kg', 12, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gudangs');
    }
};
