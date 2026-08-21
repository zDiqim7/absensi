<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Card extends Model
{
    protected $fillable = [
        'student_id',
        'card_identifier',
        'active',
        'registered_at',
        'disabled_at',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'registered_at' => 'datetime',
            'disabled_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
