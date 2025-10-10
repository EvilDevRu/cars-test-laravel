<?php

namespace Database\Factories;
use App\Enums\CarComfortLevelEnum;
use Illuminate\Database\Eloquent\Factories\Factory;

class CarFactory extends Factory
{
    public function definition(): array
    {
        $carBrands = [
            'Toyota', 'Honda', 'Ford', 'BMW', 'Mercedes-Benz',
            'Audi', 'Volkswagen', 'Hyundai', 'Kia', 'Skoda',
            'Nissan', 'Mazda', 'Subaru', 'Lexus', 'Volvo'
        ];

        $carModels = [
            'Camry', 'Civic', 'Focus', 'X5', 'C-Class', 'A4',
            'Golf', 'Solaris', 'Rio', 'Octavia', 'Altima',
            'CX-5', 'Outback', 'RX', 'XC60'
        ];

        $comfortLevels = CarComfortLevelEnum::cases();

        return [
            'name' => $this->faker->randomElement($carBrands) . ' ' .
                $this->faker->randomElement($carModels),
            'comfort_level_id' => $this->faker->randomElement($comfortLevels)->value,
        ];
    }
}
