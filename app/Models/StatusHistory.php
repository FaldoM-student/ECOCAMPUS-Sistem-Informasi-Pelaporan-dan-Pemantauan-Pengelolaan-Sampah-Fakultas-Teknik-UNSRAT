<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusHistory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'report_id',
        'changed_by',
        'from_status',
        'to_status',
        'note',
        'changed_at',
    ];

    protected function casts(): array
    {
        return [
            'changed_at' => 'datetime',
        ];
    }

    // Relasi: Riwayat merujuk ke 1 Laporan
    public function report()
    {
        return $this->belongsTo(Report::class, 'report_id');
    }

    // Relasi: Riwayat dicatat oleh 1 User (Petugas/Admin/Pelapor)
    public function changer()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}