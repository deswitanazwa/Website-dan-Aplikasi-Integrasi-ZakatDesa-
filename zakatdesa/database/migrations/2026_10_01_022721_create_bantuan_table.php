<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bantuan', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('sumber_bantuan_id');
            $table->string('nama_bantuan', 100);
            $table->decimal('jumlah', 15, 2);
            $table->string('satuan', 30)->nullable();
            $table->date('tanggal_masuk')->nullable();
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('operator_id')->nullable();

            $table->foreign('sumber_bantuan_id')->references('id')->on('sumber_bantuan')
                  ->onUpdate('cascade');
            $table->foreign('operator_id')->references('id')->on('users')
                  ->onDelete('set null')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bantuan');
    }
};