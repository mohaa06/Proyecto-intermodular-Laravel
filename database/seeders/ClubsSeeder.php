<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Club;

class ClubsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $club1 = Club::create([
            'nombre' => 'ATLAN',
            'estadio' => 'Estadio Mar Azul',
            'anyo_fundado' => 1978,
            'presidente' => 'Ricardo Valverde',
            'entrenador' => 'Martin Dalas'
        ]);

        $club2 = Club::create([
            'nombre' => 'USNTE',
            'estadio' => 'Estadio Monte Alto',
            'anyo_fundado' => 1986,
            'presidente' => 'Laura Benítez',
            'entrenador' => 'Andrés Molina'
        ]);

        $club3 = Club::create([
            'nombre' => 'RCOST',
            'estadio' => 'Arena Dorada',
            'anyo_fundado' => 1995,
            'presidente' => 'Javier Cifuentes',
            'entrenador' => 'Sergio Alcázar'
        ]);
    }
}
