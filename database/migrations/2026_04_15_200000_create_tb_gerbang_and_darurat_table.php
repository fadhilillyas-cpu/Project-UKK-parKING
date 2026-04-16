<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_gerbang', function (Blueprint $table) {
            $table->increments('id_gerbang');
            $table->string('nama_gerbang', 100);
            $table->enum('tipe', ['masuk', 'keluar']);
            $table->enum('status', ['buka', 'tutup'])->default('buka');
            $table->unsignedInteger('id_area');
            $table->timestamps();

            $table->foreign('id_area')->references('id_area')->on('tb_area_parkir')->onDelete('cascade');
        });

        Schema::create('tb_darurat', function (Blueprint $table) {
            $table->increments('id_darurat');
            $table->string('lokasi', 100);
            $table->text('pesan')->nullable();
            $table->enum('status', ['baru', 'ditangani'])->default('baru');
            $table->unsignedInteger('ditangani_oleh')->nullable();
            $table->timestamps();

            $table->foreign('ditangani_oleh')->references('id_user')->on('tb_user')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_darurat');
        Schema::dropIfExists('tb_gerbang');
    }
};
