<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pista_id',
        'fecha',
        'hora_inicio',
        'hora_fin'
    ];

    public function pista()
    {
        return $this->belongsTo(Pista::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
