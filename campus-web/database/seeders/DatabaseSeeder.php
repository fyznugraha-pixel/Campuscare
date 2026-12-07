<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@campuscare.id'],
            [
                'name' => 'Admin CampusCare',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'satpam@campuscare.id'],
            [
                'name' => 'Satpam CampusCare',
                'password' => Hash::make('password'),
                'role' => 'satpam',
            ]
        );

        User::updateOrCreate(
            ['email' => 'mahasiswa@campuscare.id'],
            [
                'name' => 'Mahasiswa CampusCare',
                'nim' => '1202220001',
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
            ]
        );
    }
}
