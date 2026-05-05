<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Merchant extends Authenticatable
{
    use Notifiable;
    
    protected $fillable = [
        'nama_toko',
        'id_mesin',
        'alamat_toko',
        'nama_pemilik',
        'email',
        'no_hp',
        'password',
        'status',
        'admin_notes',
        'foto',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }
}
