<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserPosition;
use Illuminate\Database\Seeder;

class UserWithPositionsSeeder extends Seeder
{
    public function run(): void
    {
        $positions = UserPosition::all();

        if ($positions->isEmpty()) {
            $positions = UserPosition::factory(8)->create();
        }

        User::factory(10)
            ->create()
            ->each(function ($user) use ($positions) {
                $user->update([
                    'position_id' => $positions->random()->id,
                ]);
            });

        $this->command->info('Создано 10 пользователей со случайными должностями!');
        $this->command->info('Логин: email из списка');
        $this->command->info('Пароль: password');
    }
}
