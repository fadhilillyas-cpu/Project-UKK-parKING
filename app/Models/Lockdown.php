<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lockdown extends Model
{
    use HasFactory;

    protected $table = 'tb_lockdown';
    protected $primaryKey = 'id_lockdown';

    protected $fillable = [
        'alasan',
        'plat_kendaraan_hilang',
        'status',
        'diaktifkan_oleh',
        'diselesaikan_oleh',
        'waktu_selesai',
    ];

    protected $casts = [
        'waktu_selesai' => 'datetime',
    ];

    public function pengaktif()
    {
        return $this->belongsTo(User::class, 'diaktifkan_oleh', 'id_user');
    }

    public function penyelesai()
    {
        return $this->belongsTo(User::class, 'diselesaikan_oleh', 'id_user');
    }

    // Helper static method
    public static function isLockdownActive()
    {
        return self::where('status', 'aktif')->exists();
    }
    
    public static function getActiveLockdown()
    {
        return self::with('pengaktif')->where('status', 'aktif')->latest()->first();
    }
}
