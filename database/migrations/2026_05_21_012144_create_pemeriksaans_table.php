<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeriksaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')
                  ->constrained('pasiens')
                  ->onDelete('cascade');
            $table->foreignId('dokter_id')
                  ->constrained('dokters')
                  ->onDelete('cascade');
            $table->date('tanggal_periksa');
            $table->text('keluhan');
            $table->text('diagnosa');
            $table->text('resep_obat');
            $table->decimal('biaya', 10, 2)->default(0);
            $table->enum('status_periksa', ['menunggu', 'selesai', 'batal'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeriksaans');
    }
};