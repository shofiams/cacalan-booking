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
        Schema::create('tempat_reservases', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tempat');
            $table->bigInteger('harga');
            $table->string('foto_tempat');
            $table->string('status');
            $table->string('kapasitas');
            $table->string('sarpras');
            $table->text('deskripsi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tempat_reservases');
    }
};
