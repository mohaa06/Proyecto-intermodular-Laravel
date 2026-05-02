<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Resource;

class ResourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $resources = [
            [
                'name' => 'Main Football Pitch',
                'description' => 'Professional natural grass pitch for 11x11 matches.',
                'location' => 'Zone A - South',
                'capacity' => 22,
                'image_path' => 'imagenes/futbol.png',
            ],
            [
                'name' => 'Tennis Court 1',
                'description' => 'Fast hard court with night lighting.',
                'location' => 'Zone B - West',
                'capacity' => 4,
                'image_path' => 'imagenes/tenis.png',
            ],
            [
                'name' => 'Basketball Court',
                'description' => 'Indoor court with official dimensions.',
                'location' => 'Indoor Pavillion',
                'capacity' => 10,
                'image_path' => 'imagenes/baloncesto.png',
            ],
            [
                'name' => 'Rugby Field',
                'description' => 'Natural grass field for rugby matches and training.',
                'location' => 'Zone C - East',
                'capacity' => 30,
                'image_path' => 'imagenes/rugby.png',
            ],
        ];

        foreach ($resources as $resource) {
            Resource::firstOrCreate(['name' => $resource['name']], $resource);
        }
    }
}
