<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabSchedule extends Model
{
    protected $fillable = [
        'lab_name',
        'date',
        'start_time',
        'end_time',
        'activity_name',
        'pic_name',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }
}