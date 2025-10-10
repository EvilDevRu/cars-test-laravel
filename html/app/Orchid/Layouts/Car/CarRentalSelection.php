<?php

namespace App\Orchid\Layouts\Car;

use App\Orchid\Filters\CarRangeFilter;
use Orchid\Filters\Filter;
use Orchid\Screen\Layouts\Selection;

class CarRentalSelection extends Selection
{
    /**
     * @return Filter[]
     */
    public function filters(): iterable
    {
        return [
            CarRangeFilter::class,
        ];
    }
}
