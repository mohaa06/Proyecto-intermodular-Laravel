<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pista extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'deporte',
        'cubierta',
        'activa'
    ];

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }
}
