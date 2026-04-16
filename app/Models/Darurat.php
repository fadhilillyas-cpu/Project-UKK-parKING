<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Darurat extends Model
{
    protected $table = 'tb_darurat';
    protected $primaryKey = 'id_darurat';
    protected $fillable = ['lokasi', 'pesan', 'status', 'ditangani_oleh'];

    public function petugas()
    {
        return $this->belongsTo(User::class, 'ditangani_oleh', 'id_user');
    }
}
