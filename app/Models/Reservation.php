<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'resource_id',
        'reservation_date',
        'start_time',
        'end_time',
        'players_count',
        'status',
        'reservation_code',
        'notes',
        'cancelled_at',
        'approved_at',
        'rejected_at',
    ];

    protected $casts = [
        'reservation_date' => 'date',
        'cancelled_at' => 'datetime',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function ($reservation) {
            if (empty($reservation->reservation_code)) {
                $reservation->reservation_code = 'RSV-' . strtoupper(Str::random(10));
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function resource(): BelongsTo
    {
        return $this->belongsTo(Resource::class);
    }

    public function canBeEdited(): bool
    {
        if (in_array($this->status, ['cancelled', 'rejected'])) {
            return false;
        }

        $reservationDateTime = \Carbon\Carbon::parse(
            $this->reservation_date->format('Y-m-d') . ' ' . $this->start_time
        );

        return now()->diffInHours($reservationDateTime, false) >= 2;
    }
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Pendiente',
            'approved' => 'Aprobada',
            'rejected' => 'Rechazada',
            'cancelled' => 'Cancelada',
            default => 'Desconocido',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger',
            'cancelled' => 'secondary',
            default => 'secondary',
        };
    }
    public function getQrPayloadAttribute(): string
    {
        return json_encode([
            'code' => $this->reservation_code,
            'user' => $this->user?->name,
            'resource' => $this->resource?->name,
            'date' => optional($this->reservation_date)->format('Y-m-d'),
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'status' => $this->status,
        ]);
    }
}