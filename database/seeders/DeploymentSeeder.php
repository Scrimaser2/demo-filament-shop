<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DeploymentSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $firstRun = DB::table('deployment_seeders')->insertOrIgnore(['name' => 'initial-data']) === 1;

            if ($firstRun && ! DB::table('catalog_categories')->exists() && ! DB::table('catalog_products')->exists()) {
                $this->callWith(DatabaseSeeder::class, ['requireSuperAdmin' => true]);

                return;
            }

            $this->call(SuperAdminSeeder::class);
        });
    }
}
