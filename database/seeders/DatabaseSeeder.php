<?php

namespace Database\Seeders;

use App\Models\User;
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
        $this->call(CatalogSeeder::class);
        $this->call(CatalogProductImagesSeeder::class);

        if (! app()->environment('production')) {
            $this->call(BuyerSeeder::class);
            $this->call(OrderChartSeeder::class);

            User::query()->firstOrCreate([
                'email' => 'admin@example.test',
            ], [
                'name' => 'Demo Administrator',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'is_admin' => true,
            ]);
        }
    }
}
