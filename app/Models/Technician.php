<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Technician extends Authenticatable
{
    use HasFactory, Notifiable;
    
    protected $fillable = [
        'nama', 'email', 'no_hp', 'password', 'password_plain', 'foto',
    ];
    
    protected $hidden = [
        'password',
        'password_plain',
        'remember_token',
    ];
}