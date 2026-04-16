<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_kendaraan', function (Blueprint $table) {
            $table->increments('id_kendaraan');
            $table->string('kode_unik', 25)->unique();
            $table->string('plat_nomor', 15)->nullable();
            $table->longText('foto_kendaraan')->nullable();
            $table->string('jenis_kendaraan', 20); // motor, mobil, lainnya
            $table->string('warna', 20);
            $table->string('pemilik', 100);
            $table->unsignedInteger('id_user');
            $table->timestamps();

            $table->foreign('id_user')->references('id_user')->on('tb_user')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_kendaraan');
    }
};
