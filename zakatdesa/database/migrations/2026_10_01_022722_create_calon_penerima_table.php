<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calon_penerima', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('warga_id');
            $table->string('jenis_bantuan', 100)->nullable();
            $table->text('alasan')->nullable();
            $table->string('status', 30)->default('Diajukan');
            $table->date('tanggal_pengajuan')->nullable();
            $table->unsignedBigInteger('operator_id')->nullable();
            $table->text('keterangan')->nullable();

            $table->foreign('warga_id')->references('id')->on('warga')
                  ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('operator_id')->references('id')->on('users')
                  ->onDelete('set null')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calon_penerima');
    }
};