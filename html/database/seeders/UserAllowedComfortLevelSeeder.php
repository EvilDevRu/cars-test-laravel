<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserAllowedComfortLevel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserAllowedComfortLevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        $users->each(function ($user) {
            // Каждому пользователю даем доступ к 1-3 случайным уровням комфорта
            $comfortLevelIds = [1, 2, 3, 4, 5];
            $randomLevels = array_rand($comfortLevelIds, rand(1, 3));

            if (!is_array($randomLevels)) {
                $randomLevels = [$randomLevels];
            }

            foreach ($randomLevels as $levelIndex) {
                UserAllowedComfortLevel::create([
                    'user_id' => $user->id,
                    'comfort_level_id' => $comfortLevelIds[$levelIndex],
                ]);
            }
        });

        $this->command->info('✅ Добавлены разрешения уровней комфорта для пользователей');
    }
}
