<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Driver;
use Illuminate\Database\Seeder;

class DriverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cars = Car::all();
        $drivers = Driver::factory(count($cars))->create();

        $cars->each(function ($car, $index) use ($drivers) {
            if (isset($drivers[$index])) {
                $car->update([
                    'driver_id' => $drivers[$index]->id,
                ]);
            }
        });

        $this->command->info('Создано 10 водителей с конкретными данными');
        $this->command->info('Водители привязаны к автомобилям');
    }
}
