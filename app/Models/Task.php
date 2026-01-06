<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'notes',
        'status',
        'deadline',
        'reminder_time',
        'attachment_path',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'datetime',
            'reminder_time' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function attachments()
    {
        return $this->hasMany(TaskAttachment::class);
    }

    public function recurrence()
    {
        return $this->hasOne(TaskRecurrence::class);
    }
}
