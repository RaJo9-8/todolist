<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskRecurrence extends Model
{
    protected $fillable = [
        'task_id',
        'repeat_type',
        'repeat_interval',
        'repeat_day',
        'repeat_time',
        'start_date',
        'end_date',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'repeat_time' => 'string',
        ];
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
