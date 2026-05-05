<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'token',
        'code',
        'merchant_data',
        'expires_at',
        'verified_at',
    ];

    protected $casts = [
        'merchant_data' => 'array',
        'expires_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function isExpired()
    {
        return $this->expires_at->isPast();
    }

    public function isVerified()
    {
        return !is_null($this->verified_at);
    }

    public function markAsVerified()
    {
        $this->verified_at = now();
        $this->save();
    }
} 