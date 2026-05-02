<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Resource;

class ResourcesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Resource::firstOrCreate(['name' => 'Center Soccer Pitch'], [
            'description' => 'Professional artificial grass soccer pitch for 11 vs 11.',
            'location' => 'Main Stadium - Zone A',
            'capacity' => 22,
            'image_path' => 'futbol.png',
            'is_active' => true,
        ]);

        Resource::firstOrCreate(['name' => 'Grand Slam Tennis Court'], [
            'description' => 'Clay court with professional lighting for night matches.',
            'location' => 'Racket Club - Court 1',
            'capacity' => 4,
            'image_path' => 'tenis.png',
            'is_active' => true,
        ]);

        Resource::firstOrCreate(['name' => 'All-Star Basketball Court'], [
            'description' => 'Indoor parquet court with electronic scoreboard.',
            'location' => 'Indoor Pavilion - Sector B',
            'capacity' => 12,
            'image_path' => 'baloncesto.png',
            'is_active' => true,
        ]);

        Resource::firstOrCreate(['name' => 'Elite Rugby Field'], [
            'description' => 'Natural grass field for rugby and football.',
            'location' => 'South Fields - Zone C',
            'capacity' => 30,
            'image_path' => 'rugby.png',
            'is_active' => true,
        ]);

        Resource::firstOrCreate(['name' => 'Pro Padel Court 1'], [
            'description' => 'Glass walled padel court with blue turf.',
            'location' => 'Racket Club - Zone D',
            'capacity' => 4,
            'image_path' => 'tenis.png',
            'is_active' => true,
        ]);
    }
}
