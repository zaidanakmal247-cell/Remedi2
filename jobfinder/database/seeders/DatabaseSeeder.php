<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Lowongan\Database\Seeders\LowonganDatabaseSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['Admin Disnaker', 'admin@jobfinder.test', 'admin'],
            ['Budi Pelamar', 'pelamar@jobfinder.test', 'pelamar'],
        ];

        foreach ($akun as [$nama, $email, $role]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->fill(['name' => $nama, 'password' => 'password']);
            $user->role = $role;
            $user->save();
        }

        // Contoh data agar pencarian dan pagination bisa langsung dicoba.
        $this->call(LowonganDatabaseSeeder::class);
    }
}
