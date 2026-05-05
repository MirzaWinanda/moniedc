<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'merchant_id',
        'deskripsi',
        'foto',
        'status',
        'waktu_lapor',
    ];

    public function assignment()
    {
        return $this->hasOne(Assignment::class);
    }

    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchant_id');
    }
}
