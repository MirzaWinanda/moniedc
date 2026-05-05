<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PasswordResetToken extends Model
{
    protected $fillable = [
        'email',
        'token',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public static function createToken($email)
    {
        // Hapus token lama untuk email yang sama
        self::where('email', $email)->delete();
        
        // Buat token baru
        $token = Str::random(60);
        
        return self::create([
            'email' => $email,
            'token' => $token,
            'expires_at' => now()->addHours(24), // Token berlaku 24 jam
        ]);
    }

    public function isExpired()
    {
        return $this->expires_at->isPast();
    }

    public function isValid()
    {
        return !$this->isExpired();
    }
}
