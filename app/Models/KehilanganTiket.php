<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KehilanganTiket extends Model
{
    use HasFactory;

    protected $table = 'tb_kehilangan_tiket';
    protected $primaryKey = 'id_kehilangan';

    protected $fillable = [
        'id_transaksi',
        'nama_pelapor',
        'no_identitas',
        'no_stnk',
        'foto_stnk',
        'foto_ktp',
        'keterangan',
        'denda',
        'id_petugas',
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_parkir');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'id_petugas', 'id_user');
    }
}
