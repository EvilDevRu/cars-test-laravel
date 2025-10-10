<?php

namespace App\Commands;

use App\Models\Car;
use App\Models\CarRental;
use App\Models\User;
use Illuminate\Support\Carbon;

class RentalCarHandler
{
    /**
     * @param RentalCarCommand $command
     * @return CarRental
     */
    public function handle(RentalCarCommand $command): CarRental
    {
        $user = User::findOrFail($command->userId);
        $car = Car::findOrFail($command->carId);
        $startDate = Carbon::parse($command->startDate);
        $endDate = Carbon::parse($command->endDate);

        // Проверяем доступность автомобиля
        if (!$car->isAvailableBetween($startDate, $endDate)) {
            throw new \DomainException('Автомобиль недоступен в выбранный период');
        }

        // Проверяем доступ пользователя к уровню комфорта
        $user->loadMissing('allowedComfortLevelsRelation');
        $allowComfortIds = $user->allowedComfortLevelsRelation->pluck('comfort_level_id')->toArray();

        if (!in_array($car->comfort_level_id, $allowComfortIds)) {
            throw new \DomainException('У вас нет доступа к автомобилям этого класса комфорта');
        }

        return CarRental::create([
            'car_id' => $car->id,
            'user_id' => $user->id,
            'rental_start' => $startDate,
            'rental_end' => $endDate,
        ]);
    }
}
