<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;
    protected $fillable = [
        'report_id', 'technician_id', 'jadwal_kunjungan', 'status', 
        'foto_sebelum', 'foto_sesudah', 'catatan_teknisi', 'waktu_selesai', 'admin_id'
    ];

    public function technician()
    {
        return $this->belongsTo(Technician::class, 'technician_id');
    }

    public function report()
    {
        return $this->belongsTo(Report::class, 'report_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
} 