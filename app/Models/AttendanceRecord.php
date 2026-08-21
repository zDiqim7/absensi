<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AttendanceRecord extends Model
{
    public const STATUS_PRESENT = 'present';

    public const STATUS_LATE = 'late';

    protected $fillable = [
        'student_id',
        'card_id',
        'attendance_date',
        'scanned_at',
        'status',
        'device_id',
    ];

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
            'scanned_at' => 'datetime',
        ];
    }

    public static function statuses(): array
    {
        return [self::STATUS_PRESENT, self::STATUS_LATE];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function corrections(): HasMany
    {
        return $this->hasMany(AttendanceCorrection::class);
    }
}
