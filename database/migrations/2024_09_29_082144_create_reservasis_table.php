<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kegiatan');
            $table->string('nomor_reservasi');
            $table->string('jumlah_orang');
            $table->date('tanggal_reservasi');
            $table->text('keterangan')->nullable();
            $table->string('status');
            $table->string('nama_penyewa');
            $table->bigInteger('jumlah_hari');
            $table->foreignId('tempat_reservasi_id');           
            $table->timestamps();
            $table->foreign('tempat_reservasi_id')->references('id')->on('tempat_reservases');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};
