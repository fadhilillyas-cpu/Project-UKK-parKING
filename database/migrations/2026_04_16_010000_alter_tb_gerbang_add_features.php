<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_gerbang', function (Blueprint $table) {
            $table->enum('jenis_kendaraan', ['motor', 'mobil'])->default('motor')->after('tipe');
            $table->datetime('buka_hingga')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('tb_gerbang', function (Blueprint $table) {
            $table->dropColumn(['jenis_kendaraan', 'buka_hingga']);
        });
    }
};
