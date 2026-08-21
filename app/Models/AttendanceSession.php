<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceSession extends Model
{
    protected $fillable = [
        'session_date',
        'opens_at',
        'closes_at',
        'late_after_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'session_date' => 'date',
            'opens_at' => 'datetime',
            'closes_at' => 'datetime',
            'late_after_at' => 'datetime',
        ];
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }
}
