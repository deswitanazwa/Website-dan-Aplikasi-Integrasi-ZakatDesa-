<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyaluran', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('penerima_id');
            $table->unsignedInteger('bantuan_id');
            $table->decimal('jumlah', 15, 2);
            $table->date('tanggal_penyaluran')->nullable();
            $table->string('status', 20)->default('Diproses');
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('operator_id')->nullable();

            $table->foreign('penerima_id')->references('id')->on('penerima_bantuan')
                  ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('bantuan_id')->references('id')->on('bantuan')
                  ->onUpdate('cascade');
            $table->foreign('operator_id')->references('id')->on('users')
                  ->onDelete('set null')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyaluran');
    }
};