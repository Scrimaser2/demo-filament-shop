<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(bool $requireSuperAdmin = false): void
    {
        $this->callWith(SuperAdminSeeder::class, ['required' => $requireSuperAdmin]);

        $this->call(CatalogSeeder::class);
        $this->call(CatalogProductImagesSeeder::class);

        if (! app()->environment('production')) {
            $this->call(BuyerSeeder::class);
            $this->call(OrderChartSeeder::class);
        }
    }
}
