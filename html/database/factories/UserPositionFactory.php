<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UserPositionFactory extends Factory
{
    public function definition(): array
    {
        $positions = [
            'Менеджер',
            'Разработчик',
            'Дизайнер',
            'Аналитик',
            'Тестировщик',
            'Администратор',
            'Директор',
            'Маркетолог',
            'Бухгалтер',
            'HR специалист'
        ];

        return [
            'name' => $this->faker->unique()->randomElement($positions),
        ];
    }
}
