<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Resource extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'location',
        'capacity',
        'image_path',
        'is_active',
    ];

    /**
     * Get the bookings for the resource.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
