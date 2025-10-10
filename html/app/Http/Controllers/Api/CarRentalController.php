<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Filters\CarRentalsRangeFilter;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\CarCollection;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class CarRentalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): ResourceCollection
    {
        $query = QueryBuilder::for(Car::class)
            ->allowedFilters([
                AllowedFilter::exact('comfort_level_id'),
                AllowedFilter::custom('date', new CarRentalsRangeFilter()),
                //  todo
            ])
            ->get();

        return new CarCollection($query);
    }
}
