<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'username',
        'name',
        'password_hash',
        'role',
        'status',
        'failed_attempts',
        'locked_until',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected function casts(): array
    {
        return [
            'locked_until' => 'datetime',
        ];
    }

    // Memberi tahu sistem Auth Laravel bahwa kolom password bernama 'password_hash'
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    // Relasi: 1 User bisa membuat banyak laporan
    public function reports()
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    // Relasi: 1 User (Petugas/Admin) bisa mengubah banyak riwayat status
    public function statusHistories()
    {
        return $this->hasMany(StatusHistory::class, 'changed_by');
    }

    // Relasi: 1 Admin memiliki banyak log aktivitas
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class, 'actor_id');
    }
}