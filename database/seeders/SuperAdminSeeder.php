<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class SuperAdminSeeder extends Seeder
{
    public function run(bool $required = true): void
    {
        $email = Str::lower(trim((string) Env::get('SUPER_ADMIN_EMAIL')));
        $password = Env::get('SUPER_ADMIN_PASSWORD');

        if (! $required && $email === '' && blank($password)) {
            return;
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255 || ! is_string($password) || blank($password)) {
            throw new RuntimeException('Укажите корректный SUPER_ADMIN_EMAIL и непустой SUPER_ADMIN_PASSWORD.');
        }

        $admin = User::query()->firstOrCreate(
            ['email' => $email],
            fn (): array => [
                'name' => 'Суперадминистратор',
                'password' => Hash::make($password),
                'is_admin' => true,
            ],
        );

        if (! $admin->is_admin) {
            throw new RuntimeException('SUPER_ADMIN_EMAIL уже используется покупателем.');
        }

        if (! $admin->wasRecentlyCreated && (! Hash::check($password, $admin->password) || Hash::needsRehash($admin->password))) {
            $admin->update(['password' => Hash::make($password)]);
        }
    }
}
