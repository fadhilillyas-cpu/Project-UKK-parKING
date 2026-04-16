<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gerbang extends Model
{
    protected $table = 'tb_gerbang';
    protected $primaryKey = 'id_gerbang';
    protected $fillable = ['nama_gerbang', 'tipe', 'jenis_kendaraan', 'status', 'id_area', 'buka_hingga'];

    protected $casts = [
        'buka_hingga' => 'datetime',
    ];

    public function area()
    {
        return $this->belongsTo(AreaParkir::class, 'id_area', 'id_area');
    }

    public function user()
    {
        return $this->hasOne(User::class, 'id_gerbang', 'id_gerbang');
    }

    public function isAutoOpen()
    {
        return $this->buka_hingga && $this->buka_hingga->isFuture();
    }

    public function autoClose()
    {
        if ($this->buka_hingga && $this->buka_hingga->isPast() && $this->status === 'buka') {
            $this->update(['status' => 'tutup', 'buka_hingga' => null]);
            return true;
        }
        return false;
    }
}
