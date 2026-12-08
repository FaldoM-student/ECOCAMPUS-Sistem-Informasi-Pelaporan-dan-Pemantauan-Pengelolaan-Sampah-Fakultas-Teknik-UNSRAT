<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'actor_id',
        'entity',
        'entity_id',
        'action',
        'detail',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    // Relasi: Log aktivitas dicatat oleh 1 Admin
    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}