<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_lockdown', function (Blueprint $table) {
            $table->increments('id_lockdown');
            $table->text('alasan');
            $table->string('plat_kendaraan_hilang', 20)->nullable();
            $table->enum('status', ['aktif', 'selesai'])->default('aktif');
            $table->unsignedInteger('diaktifkan_oleh');
            $table->unsignedInteger('diselesaikan_oleh')->nullable();
            $table->datetime('waktu_selesai')->nullable();
            $table->timestamps();

            $table->foreign('diaktifkan_oleh')->references('id_user')->on('tb_user')->onDelete('cascade');
            $table->foreign('diselesaikan_oleh')->references('id_user')->on('tb_user')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_lockdown');
    }
};
