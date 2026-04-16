<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // 1. Beritahu Laravel nama tabel kita yang sebenarnya
    protected $table = 'tb_user';
    
    // 2. Beritahu Laravel primary key kita
    protected $primaryKey = 'id_user';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama_lengkap', // Sesuai dengan typo di soal UKK
        'username',
        'password',
        'role',
        'status_aktif',
        'id_gerbang',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function gerbang()
    {
        return $this->belongsTo(Gerbang::class, 'id_gerbang', 'id_gerbang');
    }

    public function isGate()
    {
        return $this->role === 'gate';
    }
}