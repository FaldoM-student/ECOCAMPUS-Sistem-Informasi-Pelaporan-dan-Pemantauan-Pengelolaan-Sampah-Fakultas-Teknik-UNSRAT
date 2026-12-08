<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    public const CREATED_AT = 'submitted_at';
    public const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'report_number',
        'reporter_id',
        'waste_spot_id',
        'waste_type',
        'photo_path',
        'description',
        'incident_time',
        'submitted_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'incident_time' => 'datetime',
            'submitted_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    // Relasi: Laporan dibuat oleh 1 User (Mahasiswa)
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    // Relasi: Laporan merujuk ke 1 Titik Sampah
    public function wasteSpot()
    {
        return $this->belongsTo(WasteSpot::class, 'waste_spot_id');
    }

    // Relasi: 1 Laporan memiliki banyak riwayat perubahan status
    public function statusHistories()
    {
        return $this->hasMany(StatusHistory::class, 'report_id')->orderBy('changed_at', 'asc');
    }
}