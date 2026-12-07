<?php

use Database\Seeders\DeploymentSeeder;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:prepare-deployment', function (): int {
    return Cache::lock('shop:prepare-deployment', 900)->block(120, function (): int {
        $status = $this->call('migrate', ['--force' => true]);

        if ($status !== 0) {
            return $status;
        }

        return $this->call('db:seed', [
            '--class' => DeploymentSeeder::class,
            '--force' => true,
        ]);
    });
})->purpose('Apply migrations and seed the database before serving requests');
