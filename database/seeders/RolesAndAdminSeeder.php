<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RolesAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole = Role::firstOrCreate(['name' => 'user']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@sportbooking.test'],
            [
                'name' => 'Admin SportBooking',
                'phone' => '600000000',
                'dni' => '00000000A',
                'birth_date' => '1990-01-01',
                'address' => 'Elche, Alicante',
                'is_active' => true,
                'password' => Hash::make('password'),
            ]
        );

        if (!$admin->hasRole($adminRole)) {
            $admin->assignRole($adminRole);
        }

        $demoUser = User::firstOrCreate(
            ['email' => 'user@sportbooking.test'],
            [
                'name' => 'Usuario Demo',
                'phone' => '611111111',
                'dni' => '11111111B',
                'birth_date' => '1998-05-20',
                'address' => 'Elche, Alicante',
                'is_active' => true,
                'password' => Hash::make('password'),
            ]
        );

        if (!$demoUser->hasRole($userRole)) {
            $demoUser->assignRole($userRole);
        }
    }
}