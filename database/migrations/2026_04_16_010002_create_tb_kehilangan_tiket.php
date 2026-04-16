<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_kehilangan_tiket', function (Blueprint $table) {
            $table->increments('id_kehilangan');
            $table->unsignedInteger('id_transaksi');
            $table->string('nama_pelapor', 100);
            $table->string('no_identitas', 50);
            $table->string('no_stnk', 50);
            $table->longText('foto_stnk')->nullable();
            $table->longText('foto_ktp')->nullable();
            $table->text('keterangan')->nullable();
            $table->decimal('denda', 10, 0)->default(50000);
            $table->unsignedInteger('id_petugas');
            $table->timestamps();

            $table->foreign('id_transaksi')->references('id_parkir')->on('tb_transaksi')->onDelete('cascade');
            $table->foreign('id_petugas')->references('id_user')->on('tb_user')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_kehilangan_tiket');
    }
};
