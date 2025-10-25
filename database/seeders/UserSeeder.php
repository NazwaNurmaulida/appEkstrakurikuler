<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'adminEkskul',
            'username' => 'admin',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole('admin');

        // Pembimbing
        $pembimbing = User::create([
            'name' => 'pembimbingEkskul',
            'username' => 'Pembimbing',
            'password' => Hash::make('password'),
        ]);
        $pembimbing->assignRole('pembimbing');

        $siswa = User::create([
            'name' => 'siswa',
            'username' => 'siswa',
            'password' => Hash::make('password'),
        ]);
        $siswa->assignRole('siswa');
    }
}
