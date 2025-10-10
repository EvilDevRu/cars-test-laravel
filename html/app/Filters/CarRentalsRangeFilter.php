<?php

namespace App\Filters;

use Spatie\QueryBuilder\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class CarRentalsRangeFilter implements Filter
{
    public function __invoke(Builder $query, $value, string $property): void
    {
        if (isset($value['start']) && isset($value['end'])) {
            $start = Carbon::parse($value['start']);
            $end = Carbon::parse($value['end']);

            $query->availableBetween($start, $end);
        }
    }
}
