<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Alter enum to add 'gate' role
        DB::statement("ALTER TABLE tb_user MODIFY COLUMN role ENUM('admin','petugas','pemilik','gate') NOT NULL");

        Schema::table('tb_user', function (Blueprint $table) {
            $table->unsignedInteger('id_gerbang')->nullable()->after('status_aktif');
            $table->foreign('id_gerbang')->references('id_gerbang')->on('tb_gerbang')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('tb_user', function (Blueprint $table) {
            $table->dropForeign(['id_gerbang']);
            $table->dropColumn('id_gerbang');
        });

        DB::statement("ALTER TABLE tb_user MODIFY COLUMN role ENUM('admin','petugas','pemilik') NOT NULL");
    }
};
