<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportSequence extends Model
{
    protected $primaryKey = 'seq_date';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'seq_date',
        'last_number',
    ];
}