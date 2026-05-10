<?php

namespace Database\Seeders;

use App\Models\Resource;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ResourceSeeder extends Seeder
{
    public function run(): void
    {
        $resources = [
            [
                'name' => 'Pista Pádel 1',
                'description' => 'Pista de pádel exterior con césped artificial y cerramiento panorámico.',
                'location' => 'Zona Norte',
                'capacity' => 4,
                'sport_type' => 'Pádel',
                'surface_type' => 'Césped artificial',
                'open_time' => '08:00',
                'close_time' => '22:00',
                'price_per_hour' => 12.50,
                'is_active' => true,
            ],
            [
                'name' => 'Pista Pádel 2',
                'description' => 'Pista de pádel cubierta ideal para jugar durante todo el año.',
                'location' => 'Pabellón Cubierto',
                'capacity' => 4,
                'sport_type' => 'Pádel',
                'surface_type' => 'Césped artificial',
                'open_time' => '08:00',
                'close_time' => '23:00',
                'price_per_hour' => 14.00,
                'is_active' => true,
            ],
            [
                'name' => 'Pista Tenis Central',
                'description' => 'Pista de tenis reglamentaria con iluminación LED y grada lateral.',
                'location' => 'Zona Central',
                'capacity' => 2,
                'sport_type' => 'Tenis',
                'surface_type' => 'Resina sintética',
                'open_time' => '09:00',
                'close_time' => '22:00',
                'price_per_hour' => 10.00,
                'is_active' => true,
            ],
            [
                'name' => 'Campo Fútbol 7',
                'description' => 'Campo de fútbol 7 con césped artificial de última generación.',
                'location' => 'Complejo Exterior',
                'capacity' => 14,
                'sport_type' => 'Fútbol 7',
                'surface_type' => 'Césped artificial',
                'open_time' => '08:00',
                'close_time' => '23:00',
                'price_per_hour' => 35.00,
                'is_active' => true,
            ],
        ];

        foreach ($resources as $resource) {
            Resource::updateOrCreate(
                ['name' => $resource['name']],
                array_merge($resource, [
                    'slug' => Str::slug($resource['name']),
                    'image' => null,
                ])
            );
        }
    }
}