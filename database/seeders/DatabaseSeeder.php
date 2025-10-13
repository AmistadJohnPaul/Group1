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
        // ✅ Call all seeders you want to run
        $this->call([
            TShirtSeeder::class,  // Runs the TShirtSeeder
        ]);
    }
}
