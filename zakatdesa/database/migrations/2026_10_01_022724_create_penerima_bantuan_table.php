<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penerima_bantuan', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('warga_id');
            $table->unsignedInteger('bantuan_id');
            $table->string('status', 20)->default('Ditetapkan');
            $table->date('tanggal_ditetapkan')->nullable();
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('operator_id')->nullable();

            $table->foreign('warga_id')->references('id')->on('warga')
                  ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('bantuan_id')->references('id')->on('bantuan')
                  ->onUpdate('cascade');
            $table->foreign('operator_id')->references('id')->on('users')
                  ->onDelete('set null')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penerima_bantuan');
    }
};