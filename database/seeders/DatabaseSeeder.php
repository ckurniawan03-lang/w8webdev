<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Urutan ini sangat penting karena ada relasi foreign key
        $this->call([
            ProductCategorySeeder::class,
            ProductSeeder::class,
            UserSeeder::class,      // User harus ada dulu
            UserRoleSeeder::class,  // Baru kemudian Role dibuat
        ]);
    }
}