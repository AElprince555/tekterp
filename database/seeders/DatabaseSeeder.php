<?php

namespace Database\Seeders;

use App\Models\General\World\Company;
use App\Models\General\World\People;
use Database\Seeders\System\ModulesSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            SuperAdminSeeder::class,
            WorldSeeder::class,
            ModulesSeeder::class,
        ]);
        Company::factory(100)->create();
        People::factory(100)->create();
    }
}
