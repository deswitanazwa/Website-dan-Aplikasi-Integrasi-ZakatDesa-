<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_bantuan', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('warga_id');
            $table->unsignedInteger('penyaluran_id');
            $table->text('keterangan')->nullable();

            $table->foreign('warga_id')->references('id')->on('warga')
                  ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('penyaluran_id')->references('id')->on('penyaluran')
                  ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_bantuan');
    }
};