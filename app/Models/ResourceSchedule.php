<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResourceSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'resource_id',
        'day_of_week',
        'open_time',
        'close_time',
        'slot_minutes',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    public function resource(): BelongsTo
    {
        return $this->belongsTo(Resource::class);
    }
}