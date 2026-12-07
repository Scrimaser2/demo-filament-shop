<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

final class BuyerSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Александр Петров', 'Мария Иванова', 'Сергей Смирнов', 'Анна Кузнецова', 'Дмитрий Волков',
            'Елена Соколова', 'Андрей Попов', 'Ольга Лебедева', 'Михаил Козлов', 'Наталья Новикова',
            'Иван Морозов', 'Татьяна Павлова', 'Артём Семёнов', 'Ирина Егорова', 'Максим Николаев',
            'Светлана Орлова', 'Роман Андреев', 'Юлия Макарова', 'Павел Захаров', 'Виктория Фёдорова',
        ];

        foreach ($names as $index => $name) {
            User::query()->updateOrCreate(
                ['email' => 'customer'.($index + 1).'@example.test'],
                [
                    'name' => $name,
                    'password' => 'password',
                    'email_verified_at' => now(),
                    'is_admin' => false,
                ],
            );
        }
    }
}
