<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pabriks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pabrik');
            $table->string('lokasi')->nullable();
            $table->foreignId('gudang_mentah_id')->constrained('gudangs')->onDelete('cascade');
            $table->foreignId('gudang_jadi_id')->constrained('gudangs')->onDelete('cascade');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pabriks');
    }
};
