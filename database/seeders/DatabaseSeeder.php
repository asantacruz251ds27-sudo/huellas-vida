<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            VeterinarioSeeder::class,
            PropietarioSeeder::class,
            CitaSeeder::class,
        ]);
    }
}