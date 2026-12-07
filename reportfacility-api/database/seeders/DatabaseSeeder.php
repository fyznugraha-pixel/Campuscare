<?php

namespace Database\Seeders;

use App\Models\Room;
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
                'nama' => 'Admin CampusCare',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'satpam@campuscare.id'],
            [
                'nama' => 'Satpam CampusCare',
                'password' => Hash::make('password'),
                'role' => 'satpam',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'mahasiswa@campuscare.id'],
            [
                'nama' => 'Mahasiswa CampusCare',
                'nim' => '1202220001',
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
                'email_verified_at' => now(),
            ]
        );

        $rooms = [
            ['nama_ruangan' => 'RKC-01', 'gedung' => 'Gedung A', 'lantai' => 'Lantai 1'],
            ['nama_ruangan' => 'Lab Cloud Computing', 'gedung' => 'Gedung B', 'lantai' => 'Lantai 3'],
            ['nama_ruangan' => 'Ruang Kuliah 302', 'gedung' => 'Gedung B', 'lantai' => 'Lantai 3'],
            ['nama_ruangan' => 'Auditorium', 'gedung' => 'Gedung Utama', 'lantai' => 'Lantai 2'],
        ];

        foreach ($rooms as $room) {
            Room::firstOrCreate($room);
        }
    }
}
