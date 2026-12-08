<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WasteSpot extends Model
{
    protected $fillable = [
        'name',
        'description',
        'latitude',
        'longitude',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    // Relasi: 1 titik sampah bisa memiliki banyak laporan
    public function reports()
    {
        return $this->hasMany(Report::class, 'waste_spot_id');
    }
}