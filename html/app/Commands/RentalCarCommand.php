<?php

namespace App\Commands;

readonly class RentalCarCommand
{
    /**
     * RentalCarCommand constructor.
     */
    public function __construct(
        public int $userId,
        public int $carId,
        public string $startDate,
        public string $endDate,
    )
    {
    }
}
