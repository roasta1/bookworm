<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['name' => 'admin'],
            [
                'email' => 'admin@bookworm.com',
                'password' => Hash::make('bookworm'),
                'full_name' => 'Администратор Системы', // ✅ Обязательно!
                'phone' => '+79000000000',              // ✅ Обязательно!
            ]
        );

        // Можно добавить тестового пользователя
        User::updateOrCreate(
            ['name' => 'test'],
            [
                'email' => 'test@example.com',
                'password' => Hash::make('123456'),
                'full_name' => 'Тестовый Пользователь',
                'phone' => '+79001234567',
            ]
        );
    }
}